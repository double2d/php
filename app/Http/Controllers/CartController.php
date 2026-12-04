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

        foreach ($items as $item) {
            $unitPrice = $item->book->sale_price ?? $item->book->price;
            $total += $unitPrice * $item->quantity;
        }

        return view('cart.index', compact('items', 'total'));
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

        if ($request->boolean('buy_now')) {
            return redirect()->route('cart.index')->with('success', "Đã thêm \"{$book->title}\" vào giỏ hàng.");
        }

        return back()->with('success', "Đã thêm \"{$book->title}\" vào giỏ hàng.");
    }

    public function update(Request $request, int $itemId)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));

        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->firstOrFail();
            $item = $cart->items()->with('book')->where('id', $itemId)->firstOrFail();
            $maxStock = max(1, $item->book->stock_quantity);
            $item->update(['quantity' => min($quantity, $maxStock)]);
        } else {
            $sessionCart = session('cart', []);
            if (isset($sessionCart[$itemId])) {
                $book = Book::find($itemId);
                $maxStock = $book ? max(1, $book->stock_quantity) : $quantity;
                $sessionCart[$itemId]['quantity'] = min($quantity, $maxStock);
                session(['cart' => $sessionCart]);
            }
        }

        return back()->with('success', 'Đã cập nhật số lượng giỏ hàng.');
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
