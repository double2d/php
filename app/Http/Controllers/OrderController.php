<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        return redirect()->route('orders.show', $order)->with('success', "Đặt hàng thành công! Mã đơn của bạn là {$order->order_code}.");
    }

    public function index()
    {
        $orders = Order::with(['items.book'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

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
}
