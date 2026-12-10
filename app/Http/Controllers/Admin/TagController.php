<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('books')->orderBy('name')->get();
        return view('admin.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['name']);
        Tag::create($validated);

        return back()->with('success', 'Đã thêm tag mới.');
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        if ($validated['name'] !== $tag->name) {
            $validated['slug'] = $this->uniqueSlug($validated['name'], $tag->id);
        }

        $tag->update($validated);
        return back()->with('success', 'Đã cập nhật tag.');
    }

    public function destroy(Tag $tag)
    {
        $tag->books()->detach();
        $tag->delete();

        return back()->with('success', 'Đã xóa tag.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'tag';
        $slug = $base;
        $i = 1;
        while (Tag::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
