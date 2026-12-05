<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public static function getCartCount(): int
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            return $cart ? (int) $cart->items()->sum('quantity') : 0;
        }

        $sessionCart = session('cart', []);
        return (int) array_sum(array_column($sessionCart, 'quantity'));
    }

    public static function mergeSessionCart(): void
    {
        if (! Auth::check()) {
            return;
        }

        $sessionCart = session('cart', []);
        if (empty($sessionCart)) {
            return;
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        foreach ($sessionCart as $bookId => $row) {
            $book = Book::find($bookId);
            if (! $book || ! $book->is_active || $book->stock_quantity < 1) {
                continue;
            }

            $item = $cart->items()->where('book_id', $bookId)->first();
            $newQty = min($book->stock_quantity, ($item?->quantity ?? 0) + (int) ($row['quantity'] ?? 1));

            if ($item) {
                $item->update(['quantity' => $newQty]);
            } else {
                $cart->items()->create([
                    'book_id' => $bookId,
                    'quantity' => $newQty,
                ]);
            }
        }

        session()->forget('cart');
    }

    public function index()
    {
        $items = collect();
        $total = 0;
        $warnings = [];

        if (Auth::check()) {
            $cart = Cart::with(['items.book.category'])->where('user_id', Auth::id())->first();
            if ($cart) {
                $items = $cart->items->filter(fn ($item) => $item->book !== null);
            }
        } else {
            $sessionCart = session('cart', []);
            if (! empty($sessionCart)) {
                $books = Book::with('category')->whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
                $items = collect($sessionCart)->map(function ($row, $bookId) use ($books) {
                    $book = $books->get($bookId);
                    if (! $book) {
                        return null;
                    }
                    return (object) [
                        'id' => $bookId,
                        'book_id' => $bookId,
                        'book' => $book,
                        'quantity' => (int) ($row['quantity'] ?? 1),
                    ];
                })->filter();
            }
        }

        $trackedPrices = session('cart_prices', []);

        foreach ($items as $item) {
            $book = $item->book;
            $unitPrice = (float) ($book->sale_price ?? $book->price);
            $total += $unitPrice * $item->quantity;

            if (! $book->is_active || $book->stock_quantity < 1) {
                $warnings[] = "Sách \"{$book->title}\" hiện đã hết hàng hoặc ngừng kinh doanh.";
            } elseif ($item->quantity > $book->stock_quantity) {
                $warnings[] = "Sách \"{$book->title}\" chỉ còn {$book->stock_quantity} cuốn trong kho (bạn đang chọn {$item->quantity}).";
            }

            if (isset($trackedPrices[$book->id]) && (float) $trackedPrices[$book->id] !== $unitPrice) {
                $oldFormatted = number_format((float) $trackedPrices[$book->id], 0, ',', '.') . 'đ';
                $newFormatted = number_format($unitPrice, 0, ',', '.') . 'đ';
                $warnings[] = "Giá sách \"{$book->title}\" đã thay đổi từ {$oldFormatted} thành {$newFormatted}.";
            }
            $trackedPrices[$book->id] = $unitPrice;
        }

        if ($items->isNotEmpty()) {
            session(['cart_prices' => $trackedPrices]);
        }

        return view('cart.index', compact('items', 'total', 'warnings'));
    }

    public function add(Request $request, Book $book)
    {
        if (! $book->is_active || $book->stock_quantity < 1) {
            return back()->with('error', 'Sách này hiện đã hết hàng.');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));

        if (Auth::check()) {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
            $item = $cart->items()->where('book_id', $book->id)->first();
            $currentQty = $item?->quantity ?? 0;
            $newQty = min($book->stock_quantity, $currentQty + $quantity);

            if ($item) {
                $item->update(['quantity' => $newQty]);
            } else {
                $cart->items()->create([
                    'book_id' => $book->id,
                    'quantity' => $newQty,
                ]);
            }
        } else {
            $sessionCart = session('cart', []);
            $currentQty = $sessionCart[$book->id]['quantity'] ?? 0;
            $sessionCart[$book->id] = [
                'quantity' => min($book->stock_quantity, $currentQty + $quantity),
            ];
            session(['cart' => $sessionCart]);
        }

        $trackedPrices = session('cart_prices', []);
        $trackedPrices[$book->id] = (float) ($book->sale_price ?? $book->price);
        session(['cart_prices' => $trackedPrices]);

        if ($request->boolean('buy_now')) {
            return redirect()->route('cart.index')->with('success', "Đã thêm \"{$book->title}\" vào giỏ hàng.");
        }

        return back()->with('success', "Đã thêm \"{$book->title}\" vào giỏ hàng.");
    }

    public function update(Request $request, int $itemId)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $appliedQty = $quantity;
        $itemSubtotal = 0;
        $warning = null;

        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->firstOrFail();
            $item = $cart->items()->with('book')->where('id', $itemId)->firstOrFail();
            $maxStock = max(1, $item->book->stock_quantity);
            $appliedQty = min($quantity, $maxStock);
            if ($quantity > $maxStock) {
                $warning = "Chỉ còn {$maxStock} cuốn trong kho.";
            }
            $item->update(['quantity' => $appliedQty]);

            $unitPrice = (float) ($item->book->sale_price ?? $item->book->price);
            $itemSubtotal = $unitPrice * $appliedQty;

            $cart->load('items.book');
            $total = $cart->items->sum(fn ($i) => ($i->book ? ($i->book->sale_price ?? $i->book->price) * $i->quantity : 0));
            $totalQty = (int) $cart->items->sum('quantity');
        } else {
            $sessionCart = session('cart', []);
            if (isset($sessionCart[$itemId])) {
                $book = Book::find($itemId);
                $maxStock = $book ? max(1, $book->stock_quantity) : $quantity;
                $appliedQty = min($quantity, $maxStock);
                if ($book && $quantity > $maxStock) {
                    $warning = "Chỉ còn {$maxStock} cuốn trong kho.";
                }
                $sessionCart[$itemId]['quantity'] = $appliedQty;
                session(['cart' => $sessionCart]);

                if ($book) {
                    $itemSubtotal = (float) ($book->sale_price ?? $book->price) * $appliedQty;
                }
            }

            $books = Book::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
            $total = 0;
            $totalQty = 0;
            foreach ($sessionCart as $bId => $row) {
                $b = $books->get($bId);
                if ($b) {
                    $total += ($b->sale_price ?? $b->price) * (int) $row['quantity'];
                    $totalQty += (int) $row['quantity'];
                }
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'quantity' => $appliedQty,
                'item_subtotal_formatted' => number_format((float) $itemSubtotal, 0, ',', '.') . 'đ',
                'total_formatted' => number_format((float) $total, 0, ',', '.') . 'đ',
                'total_quantity' => $totalQty,
                'warning' => $warning,
            ]);
        }

        return back()->with('success', $warning ?? 'Đã cập nhật số lượng giỏ hàng.');
    }

    public function remove(int $itemId)
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            if ($cart) {
                CartItem::where('cart_id', $cart->id)->where('id', $itemId)->delete();
            }
        } else {
            $sessionCart = session('cart', []);
            unset($sessionCart[$itemId]);
            session(['cart' => $sessionCart]);
        }

        return back()->with('success', 'Đã xóa sách khỏi giỏ hàng.');
    }
}
