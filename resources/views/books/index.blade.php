@extends('layouts.app')

@section('title', 'Tủ Sách Mới — Sóng Xanh Books')

@section('content')
    <div class="hero-ocean py-4 mb-4 border-bottom" style="border-color: var(--ocean-200) !important;">
        <div class="container">
            <span class="section-pill mb-2"><i class="bi bi-journal-text me-1"></i>Tủ sách chính hãng</span>
            <h1 class="fw-bold mb-1" style="color: var(--ocean-900);">Tất Cả Sách Mới</h1>
            <p class="text-muted mb-0">Tìm kiếm và lọc sách theo thể loại, thẻ xu hướng, nhà xuất bản và mức giá.</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4">
            {{-- Sidebar bộ lọc --}}
            <div class="col-lg-3">
                <form action="{{ route('books.index') }}" method="GET" class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                    <h6 class="fw-bold mb-3" style="color: var(--ocean-900);">
                        <i class="bi bi-funnel me-2 text-primary"></i>Bộ lọc tìm kiếm
                    </h6>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Từ khóa</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-3" placeholder="Tên sách, tác giả, ISBN...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Thể loại</label>
                        <select name="category" class="form-select rounded-3">
                            <option value="">-- Tất cả thể loại --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                    {{ $category->name }} ({{ $category->books_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Thẻ nổi bật</label>
                        <select name="tag" class="form-select rounded-3">
                            <option value="">-- Tất cả thẻ --</option>
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->slug }}" @selected(request('tag') === $tag->slug)>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nhà xuất bản / NCC</label>
                        <select name="supplier" class="form-select rounded-3">
                            <option value="">-- Tất cả NXB --</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected((string) request('supplier') === (string) $supplier->id)>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Khoảng giá (VNĐ)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" min="0" step="1000" class="form-control form-control-sm rounded-3" placeholder="Từ">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" min="0" step="1000" class="form-control form-control-sm rounded-3" placeholder="Đến">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sắp xếp</label>
                        <select name="sort" class="form-select rounded-3">
                            <option value="">Mới thêm gần đây</option>
                            <option value="newest" @selected(request('sort') === 'newest')>Năm xuất bản mới nhất</option>
                            <option value="featured" @selected(request('sort') === 'featured')>Nổi bật nhất</option>
                            <option value="bestseller" @selected(request('sort') === 'bestseller')>Bán chạy nhất</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá thấp đến cao</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá cao đến thấp</option>
                        </select>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="sale" value="1" id="saleOnly" @checked(request()->boolean('sale'))>
                        <label class="form-check-label small fw-semibold" for="saleOnly">
                            Chỉ hiện sách đang giảm giá
                        </label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-ocean btn-sm py-2">
                            <i class="bi bi-search me-1"></i>Áp dụng bộ lọc
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-ocean-outline btn-sm py-2">
                            Xóa bộ lọc
                        </a>
                    </div>
                </form>
            </div>

            {{-- Danh sách sách --}}
            <div class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <span class="text-muted small">
                        Tìm thấy <strong>{{ $books->total() }}</strong> cuốn sách
                    </span>
                </div>

                @if ($books->isEmpty())
                    <div class="p-5 rounded-4 bg-white text-center shadow-sm border" style="border-color: var(--ocean-100) !important;">
                        <i class="bi bi-book fs-1 text-primary d-block mb-2"></i>
                        <h5 class="fw-bold">Không tìm thấy sách phù hợp</h5>
                        <p class="text-muted small mb-3">Thử đổi từ khóa hoặc xóa bớt bộ lọc để xem thêm nhiều đầu sách mới.</p>
                        <a href="{{ route('books.index') }}" class="btn btn-ocean btn-sm px-4">Xem tất cả sách</a>
                    </div>
                @else
                    <div class="row g-4">
                        @foreach ($books as $book)
                            <div class="col-6 col-md-4">
                                @include('components.book-card', ['book' => $book])
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        {{ $books->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
