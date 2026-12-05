<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\Supplier;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'tags', 'supplier'])
            ->withAvg(['reviews' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews' => fn ($q) => $q->where('is_approved', true)])
            ->where('is_active', true);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($tagSlug = $request->input('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        if ($supplierId = $request->input('supplier')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($request->boolean('sale')) {
            $query->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [(float) $request->input('min_price')]);
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [(float) $request->input('max_price')]);
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'featured' => $query->orderByDesc('is_featured')->latest(),
            'newest' => $query->orderByDesc('published_year')->latest(),
            'bestseller' => $query
                ->withSum(['orderItems as sold_count' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', '!=', 'cancelled'))], 'quantity')
                ->orderByDesc('sold_count'),
            default => $query->latest(),
        };

        $books = $query->paginate(12)->withQueryString();
        $categories = Category::withCount(['books' => fn ($q) => $q->where('is_active', true)])->get();
        $tags = Tag::all();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('books.index', compact('books', 'categories', 'tags', 'suppliers'));
    }

    public function suggest(Request $request)
    {
        $q = trim((string) $request->input('q'));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $books = Book::where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            })
            ->orderByDesc('is_featured')
            ->take(6)
            ->get(['id', 'title', 'slug', 'author', 'price', 'sale_price'])
            ->map(function ($book) {
                $final = $book->sale_price ?? $book->price;
                return [
                    'title' => $book->title,
                    'author' => $book->author,
                    'url' => route('books.show', $book->slug),
                    'price' => number_format((float) $final, 0, ',', '.') . 'đ',
                ];
            });

        return response()->json($books);
    }

    public function show(string $slug)
    {
        $book = Book::with([
            'category',
            'supplier',
            'tags',
            'reviews' => fn ($q) => $q->where('is_approved', true)->with('user')->latest(),
        ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $avgRating = round((float) $book->reviews->avg('rating'), 1);

        $relatedBooks = Book::with(['category', 'tags'])
            ->withAvg(['reviews' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->where('is_active', true)
            ->where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();

        $canReview = Auth::check() && $this->hasPurchasedBook(Auth::id(), $book->id);
        $hasReviewed = Auth::check() && $book->reviews->contains('user_id', Auth::id());

        return view('books.show', compact('book', 'avgRating', 'relatedBooks', 'canReview', 'hasReviewed'));
    }

    public function storeReview(Request $request, Book $book)
    {
        if (! $this->hasPurchasedBook(Auth::id(), $book->id)) {
            return back()->with('error', 'Chỉ khách hàng đã mua và hoàn thành đơn hàng sách này mới được phép đánh giá.');
        }

        if (Review::where('user_id', Auth::id())->where('book_id', $book->id)->exists()) {
            return back()->with('error', 'Bạn đã đánh giá cuốn sách này rồi.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
            'comment.required' => 'Vui lòng nhập nội dung nhận xét.',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá cho cuốn sách này!');
    }

    private function hasPurchasedBook(int $userId, int $bookId): bool
    {
        return Order::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereHas('items', fn ($q) => $q->where('book_id', $bookId))
            ->exists();
    }
}
