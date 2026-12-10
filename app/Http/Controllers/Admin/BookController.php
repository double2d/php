<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'supplier', 'tags'])->latest();

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $books = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.books.create', compact('categories', 'suppliers', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBook($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $this->storeCover($request->file('cover_image'));
        }

        $book = Book::create($validated);
        $book->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.books.index')->with('success', "Đã thêm sách \"{$book->title}\" thành công.");
    }

    public function edit(Book $book)
    {
        $book->load('tags');
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'categories', 'suppliers', 'tags'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $this->validateBook($request, $book->id);
        if ($validated['title'] !== $book->title) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $book->id);
        }
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $this->storeCover($request->file('cover_image'));
        }

        $book->update($validated);
        $book->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.books.index')->with('success', "Đã cập nhật sách \"{$book->title}\".");
    }

    public function destroy(Book $book)
    {
        if ($book->orderItems()->exists()) {
            return back()->with('error', "Không thể xóa \"{$book->title}\" vì đã có trong đơn hàng của khách.");
        }

        $book->tags()->detach();
        $book->delete();

        return back()->with('success', "Đã xóa sách \"{$book->title}\".");
    }

    public function quickUpdate(Request $request, Book $book)
    {
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
        ]);

        if ($book->sale_price !== null && (float) $book->sale_price >= (float) $validated['price']) {
            return back()->with('error', 'Giá gốc mới phải lớn hơn giá khuyến mãi hiện tại.');
        }

        $book->update($validated);

        return back()->with('success', "Đã cập nhật nhanh giá & tồn kho cho \"{$book->title}\".");
    }

    public function toggleActive(Book $book)
    {
        $book->update(['is_active' => ! $book->is_active]);
        return back()->with('success', 'Đã cập nhật trạng thái hiển thị sách.');
    }

    public function toggleFeatured(Book $book)
    {
        $book->update(['is_featured' => ! $book->is_featured]);
        return back()->with('success', 'Đã cập nhật trạng thái nổi bật.');
    }

    public function exportCsv()
    {
        $books = Book::with(['category', 'supplier'])->orderBy('id')->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="books_' . now()->format('Ymd') . '.csv"',
        ];

        return response()->stream(function () use ($books) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Tên sách', 'Tác giả', 'ISBN', 'Thể loại', 'NXB', 'Giá gốc', 'Giá sale', 'Tồn kho', 'Trạng thái']);
            foreach ($books as $b) {
                fputcsv($out, [
                    $b->id,
                    $b->title,
                    $b->author,
                    $b->isbn,
                    $b->category?->name,
                    $b->supplier?->name,
                    $b->price,
                    $b->sale_price,
                    $b->stock_quantity,
                    $b->is_active ? 'Đang bán' : 'Ẩn',
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }

    private function validateBook(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:50'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'pages' => ['nullable', 'integer', 'min:1'],
            'published_year' => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'sale_price.lt' => 'Giá khuyến mãi phải nhỏ hơn giá gốc.',
            'cover_image.max' => 'Ảnh bìa tối đa 2MB.',
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'book';
        $slug = $base;
        $i = 1;
        while (Book::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function storeCover($file): string
    {
        $dir = public_path('uploads/books');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = uniqid('book_') . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);
        return '/uploads/books/' . $name;
    }
}
