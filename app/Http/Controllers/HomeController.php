<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\Supplier;
use App\Models\Tag;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['books' => fn ($q) => $q->where('is_active', true)])->get();
        $tags = Tag::withCount(['books' => fn ($q) => $q->where('is_active', true)])->get();

        // Top 6 sách bán chạy nhất (tổng số lượng trong các đơn không bị hủy)
        $featuredBooks = Book::with(['category', 'tags', 'supplier'])
            ->withSum(['orderItems as sold_count' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', '!=', 'cancelled'))], 'quantity')
            ->where('is_active', true)
            ->orderByDesc('sold_count')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        $totalActiveBooks = Book::where('is_active', true)->count();
        $newBooksLimit = $totalActiveBooks > 0 ? (int) max(1, ceil($totalActiveBooks * 0.10)) : 0;

        $newBooks = $newBooksLimit > 0
            ? Book::with(['category', 'tags', 'supplier'])
                ->withAvg(['reviews' => fn ($q) => $q->where('is_approved', true)], 'rating')
                ->withCount(['reviews' => fn ($q) => $q->where('is_approved', true)])
                ->where('is_active', true)
                ->orderByDesc('published_year')
                ->latest()
                ->take($newBooksLimit)
                ->get()
            : collect();

        $reviews = Review::with(['user', 'book'])
            ->where('is_approved', true)
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'books_count' => $totalActiveBooks,
            'categories_count' => Category::count(),
            'suppliers_count' => Supplier::where('is_active', true)->count(),
            'reviews_count' => Review::where('is_approved', true)->count(),
        ];

        return view('home', compact(
            'categories',
            'tags',
            'featuredBooks',
            'newBooks',
            'reviews',
            'stats'
        ));
    }
}
