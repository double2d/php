<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label small fw-semibold">Tên sách <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Tác giả <span class="text-danger">*</span></label>
        <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-semibold">Danh mục <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select" required>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string) old('category_id', $book->category_id ?? '') === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Nhà cung cấp / NXB <span class="text-danger">*</span></label>
        <select name="supplier_id" class="form-select" required>
            @foreach ($suppliers as $sup)
                <option value="{{ $sup->id }}" @selected((string) old('supplier_id', $book->supplier_id ?? '') === (string) $sup->id)>{{ $sup->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Mã ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" class="form-control">
    </div>

    <div class="col-md-3">
        <label class="form-label small fw-semibold">Giá gốc (VNĐ) <span class="text-danger">*</span></label>
        <input type="number" name="price" value="{{ old('price', isset($book) ? (int) $book->price : '') }}" min="0" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold">Giá khuyến mãi</label>
        <input type="number" name="sale_price" value="{{ old('sale_price', isset($book) && $book->sale_price ? (int) $book->sale_price : '') }}" min="0" class="form-control">
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Tồn kho <span class="text-danger">*</span></label>
        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $book->stock_quantity ?? 0) }}" min="0" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Số trang</label>
        <input type="number" name="pages" value="{{ old('pages', $book->pages ?? '') }}" min="1" class="form-control">
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Năm XB</label>
        <input type="number" name="published_year" value="{{ old('published_year', $book->published_year ?? date('Y')) }}" min="1900" class="form-control">
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-semibold">Ảnh bìa (JPG/PNG/WEBP, tối đa 2MB)</label>
        <input type="file" name="cover_image" class="form-control" accept="image/jpeg,image/png,image/webp">
        @if (! empty($book?->cover_image))
            <div class="mt-2">
                <img src="{{ $book->cover_image }}" alt="" style="height: 80px;" class="rounded border">
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-semibold">Gắn thẻ (Tags)</label>
        @php
            $selectedTags = old('tags', isset($book) ? $book->tags->pluck('id')->all() : []);
        @endphp
        <div class="d-flex flex-wrap gap-3 pt-1">
            @foreach ($tags as $tag)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                    <label class="form-check-label small" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-12">
        <label class="form-label small fw-semibold">Mô tả chi tiết sách</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $book->description ?? '') }}</textarea>
    </div>

    <div class="col-12 d-flex gap-4">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $book->is_active ?? true))>
            <label class="form-check-label small fw-semibold" for="is_active">Đang bán (Hiển thị)</label>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $book->is_featured ?? false))>
            <label class="form-check-label small fw-semibold" for="is_featured">Sách nổi bật</label>
        </div>
    </div>
</div>
