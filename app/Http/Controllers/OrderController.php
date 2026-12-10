<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Cart::with(['items.book'])->where('user_id', Auth::id())->first();
        $items = $cart ? $cart->items->filter(fn ($item) => $item->book !== null) : collect();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $total = $items->sum(fn ($item) => ($item->book->sale_price ?? $item->book->price) * $item->quantity);

        return view('orders.checkout', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,banking'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_name.required' => 'Vui lòng nhập họ tên người nhận.',
            'customer_email.required' => 'Vui lòng nhập email.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại.',
            'shipping_address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
        ]);

        $cart = Cart::with(['items.book'])->where('user_id', Auth::id())->first();
        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        try {
            $order = DB::transaction(function () use ($cart, $validated) {
                $totalAmount = 0;

                foreach ($cart->items as $item) {
                    $book = Book::lockForUpdate()->find($item->book_id);
                    if (! $book || ! $book->is_active || $book->stock_quantity < $item->quantity) {
                        throw new \RuntimeException("Sách \"{$item->book?->title}\" không đủ số lượng tồn kho.");
                    }
                    $unitPrice = $book->sale_price ?? $book->price;
                    $totalAmount += $unitPrice * $item->quantity;
                }

                $order = Order::create([
                    'order_code' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id' => Auth::id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'total_amount' => $totalAmount,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'unpaid',
                    'status' => 'pending',
                    'note' => $validated['note'] ?? null,
                ]);

                foreach ($cart->items as $item) {
                    $book = Book::lockForUpdate()->find($item->book_id);
                    $unitPrice = $book->sale_price ?? $book->price;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $book->id,
                        'quantity' => $item->quantity,
                        'price' => $unitPrice,
                    ]);

                    $book->decrement('stock_quantity', $item->quantity);
                }

                $cart->items()->delete();

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($order->payment_method === 'banking') {
            return redirect()->route('orders.payment', $order);
        }

        return redirect()->route('orders.success', $order);
    }

    public function payment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.success', $order);
        }

        $bankInfo = [
            'bank_id' => config('services.sepay.bank_id', 'MB'),
            'bank_name' => config('services.sepay.bank_name', 'MB Bank (Ngân hàng Quân Đội)'),
            'account_no' => config('services.sepay.account_no', '0000858222107'),
            'account_name' => config('services.sepay.account_name', 'HA TRIEU CHINH'),
        ];

        $amount = (int) round((float) $order->total_amount);
        $qrUrl = sprintf(
            'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
            $bankInfo['bank_id'],
            $bankInfo['account_no'],
            $amount,
            urlencode($order->order_code),
            urlencode($bankInfo['account_name'])
        );

        $sepayConfigured = filled(config('services.sepay.api_token'));

        return view('orders.payment', compact('order', 'bankInfo', 'qrUrl', 'amount', 'sepayConfigured'));
    }

    public function checkPayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'paid' => true,
                'redirect_url' => route('orders.success', $order),
            ]);
        }

        $token = config('services.sepay.api_token');
        if (blank($token)) {
            return response()->json([
                'paid' => false,
                'configured' => false,
            ]);
        }

        try {
            $response = Http::withToken($token)
                ->timeout(8)
                ->get('https://my.sepay.vn/userapi/transactions/list', [
                    'account_number' => config('services.sepay.account_no'),
                    'limit' => 20,
                ]);

            if ($response->successful()) {
                $transactions = $response->json('transactions', []);
                $targetCode = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $order->order_code));
                $requiredAmount = (float) $order->total_amount;

                foreach ($transactions as $tx) {
                    $amountIn = (float) ($tx['amount_in'] ?? 0);
                    $content = strtoupper(preg_replace('/[^A-Z0-9]/i', '', (string) ($tx['transaction_content'] ?? '')));

                    if ($amountIn >= $requiredAmount && $targetCode !== '' && str_contains($content, $targetCode)) {
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => $order->status === 'pending' ? 'confirmed' : $order->status,
                        ]);

                        return response()->json([
                            'paid' => true,
                            'redirect_url' => route('orders.success', $order),
                        ]);
                    }
                }
            }
        } catch (\Throwable $e) {
            return response()->json([
                'paid' => false,
                'configured' => true,
            ]);
        }

        return response()->json([
            'paid' => false,
            'configured' => true,
        ]);
    }

    public function confirmPayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status === 'cancelled') {
            return redirect()->route('orders.show', $order)->with('error', 'Đơn hàng này đã bị hủy.');
        }

        $order->update([
            'payment_status' => 'paid',
            'status' => $order->status === 'pending' ? 'confirmed' : $order->status,
        ]);

        return redirect()->route('orders.success', $order)
            ->with('success', 'Xác nhận thanh toán chuyển khoản thành công!');
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.book']);

        return view('orders.success', compact('order'));
    }

    public function index(Request $request)
    {
        $query = Order::with(['items.book'])
            ->where('user_id', Auth::id())
            ->latest();

        $allowedStatuses = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
        if (in_array($request->input('status'), $allowedStatuses, true)) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.book']);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy đơn hàng đang ở trạng thái chờ xác nhận.');
        }

        DB::transaction(function () use ($order) {
            $order->load('items');
            foreach ($order->items as $item) {
                Book::where('id', $item->book_id)->increment('stock_quantity', $item->quantity);
            }
            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', "Đã hủy đơn hàng {$order->order_code}.");
    }

    public function reorder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.book');
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $addedCount = 0;
        $skipped = [];

        foreach ($order->items as $oldItem) {
            $book = $oldItem->book;
            if (! $book || ! $book->is_active || $book->stock_quantity < 1) {
                $skipped[] = $book?->title ?? 'Sách không còn tồn tại';
                continue;
            }

            $cartItem = $cart->items()->where('book_id', $book->id)->first();
            $newQty = min($book->stock_quantity, ($cartItem?->quantity ?? 0) + $oldItem->quantity);

            if ($cartItem) {
                $cartItem->update(['quantity' => $newQty]);
            } else {
                $cart->items()->create([
                    'book_id' => $book->id,
                    'quantity' => $newQty,
                ]);
            }
            $addedCount++;
        }

        if ($addedCount === 0) {
            return back()->with('error', 'Các sách trong đơn này hiện đã hết hàng hoặc ngừng kinh doanh.');
        }

        $message = "Đã thêm {$addedCount} đầu sách từ đơn {$order->order_code} vào giỏ hàng.";
        if (! empty($skipped)) {
            $message .= ' (Bỏ qua do hết hàng: ' . implode(', ', $skipped) . ')';
        }

        return redirect()->route('cart.index')->with('success', $message);
    }
}
