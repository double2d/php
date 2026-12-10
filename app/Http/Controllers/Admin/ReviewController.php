<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'book'])->latest();

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->input('book_id'));
        }

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->input('rating'));
        }

        $reviews = $query->paginate(15)->withQueryString();
        $books = Book::orderBy('title')->get(['id', 'title']);

        return view('admin.reviews.index', compact('reviews', 'books'));
    }

    public function toggleApproval(Review $review)
    {
        $review->update(['is_approved' => ! $review->is_approved]);
        return back()->with('success', 'Đã cập nhật trạng thái duyệt đánh giá.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Đã xóa đánh giá.');
    }
}
