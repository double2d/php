@extends('layouts.app')

@section('title', $book->title . ' — Sóng Xanh Books')

@section('content')
    @php
        $finalPrice = $book->sale_price ?? $book->price;
        $hasDiscount = $book->sale_price && $book->sale_price < $book->price;
        $discountPercent = $hasDiscount ? round((($book->price - $book->sale_price) / $book->price) * 100) : 0;
    @endphp

    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('books.index') }}" class="text-decoration-none">Sách mới</a></li>
                @if ($book->category)
                    <li class="breadcrumb-item">
                        <a href="{{ route('books.index', ['category' => $book->category->slug]) }}" class="text-decoration-none">
                            {{ $book->category->name }}
                        </a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($book->title, 40) }}</li>
            </ol>
        </nav>

        {{-- Thông tin chính của sách --}}
        <div class="p-4 p-lg-5 rounded-5 bg-white shadow-sm border mb-5" style="border-color: var(--ocean-100) !important;">
            <div class="row g-4 g-lg-5">
                <div class="col-md-5 col-lg-4">
                    <div class="book-cover-box rounded-4 shadow-sm border" style="border-color: var(--ocean-200) !important;">
                        @if ($book->cover_image)
                            <img src="{{ $book->cover_image }}" alt="{{ $book->title }}">
                        @else
                            <div class="text-center p-4 d-flex flex-column align-items-center justify-content-center h-100 w-100" style="background: linear-gradient(155deg, #bae6fd 0%, #e0f2fe 55%, #f0f9ff 100%);">
                                <i class="bi bi-journal-bookmark-fill mb-3" style="font-size: 4rem; color: #0284c7;"></i>
                                <h5 class="fw-bold text-center" style="color: #0c4a6e;">{{ $book->title }}</h5>
                                <span class="text-muted small">{{ $book->author }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-7 col-lg-8 d-flex flex-column">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @if ($book->category)
                            <a href="{{ route('books.index', ['category' => $book->category->slug]) }}" class="section-pill text-decoration-none">
                                {{ $book->category->name }}
                            </a>
                        @endif
                        @foreach ($book->tags as $tag)
                            <a href="{{ route('books.index', ['tag' => $tag->slug]) }}" class="badge rounded-pill text-decoration-none px-3 py-2" style="background:var(--ocean-50);color:var(--ocean-700);border:1px solid var(--ocean-200);">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>

                    <h1 class="fw-bold mb-2" style="color: var(--ocean-900);">{{ $book->title }}</h1>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3 text-muted small">
                        <span>Tác giả: <strong class="text-dark">{{ $book->author }}</strong></span>
                        <span>•</span>
                        <span>NXB: <strong class="text-dark">{{ $book->supplier?->name ?? 'Đang cập nhật' }}</strong></span>
                        <span>•</span>
                        <span class="text-warning fw-semibold">
                            <i class="bi bi-star-fill"></i> {{ $avgRating > 0 ? $avgRating : 'Chưa có' }} ({{ $book->reviews->count() }} đánh giá)
                        </span>
                    </div>

                    <div class="p-3 rounded-4 mb-4" style="background: var(--ocean-50); border: 1px solid var(--ocean-100);">
                        <div class="d-flex align-items-baseline gap-3 flex-wrap">
                            <span class="fs-2 fw-bold" style="color: var(--ocean-700);">
                                {{ number_format((float) $finalPrice, 0, ',', '.') }}đ
                            </span>
                            @if ($hasDiscount)
                                <span class="fs-5 text-muted text-decoration-line-through">
                                    {{ number_format((float) $book->price, 0, ',', '.') }}đ
                                </span>
                                <span class="badge rounded-pill bg-danger">Tiết kiệm {{ $discountPercent }}%</span>
                            @endif
                        </div>
                        <div class="small mt-1">
                            Tình trạng:
                            @if ($book->stock_quantity > 0)
                                <span class="text-success fw-semibold">Còn hàng ({{ $book->stock_quantity }} cuốn mới)</span>
                            @else
                                <span class="text-danger fw-semibold">Tạm hết hàng</span>
                            @endif
                        </div>
                    </div>

                    @if ($book->stock_quantity > 0)
                        <form action="{{ route('cart.add', $book) }}" method="POST" class="mb-4">
                            @csrf
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <div class="input-group" style="width: 140px;">
                                    <span class="input-group-text bg-white">SL</span>
                                    <input type="number" name="quantity" value="1" min="1" max="{{ $book->stock_quantity }}" class="form-control text-center">
                                </div>
                                <button type="submit" class="btn btn-ocean-outline px-4 py-2">
                                    <i class="bi bi-cart-plus me-2"></i>Thêm vào giỏ
                                </button>
                                <button type="submit" name="buy_now" value="1" class="btn btn-ocean px-4 py-2">
                                    <i class="bi bi-bag-check me-2"></i>Mua ngay
                                </button>
                            </div>
                        </form>
                    @endif

                    <div class="row g-2 small text-muted mb-4">
                        <div class="col-sm-4">
                            <div class="p-2 rounded-3 bg-light">ISBN: <strong class="text-dark">{{ $book->isbn ?? '—' }}</strong></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-2 rounded-3 bg-light">Số trang: <strong class="text-dark">{{ $book->pages ?? '—' }} trang</strong></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-2 rounded-3 bg-light">Năm XB: <strong class="text-dark">{{ $book->published_year ?? '—' }}</strong></div>
                        </div>
                    </div>

                    <div>
                        <h6 class="fw-bold" style="color: var(--ocean-900);">Giới thiệu nội dung</h6>
                        <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $book->description ?: 'Sách mới chính hãng, nội dung đang được cập nhật.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Đánh giá & Bình luận --}}
        <div class="row g-4 mb-5">
            <div class="col-lg-5">
                <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                    <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">
                        <i class="bi bi-star-half me-2 text-warning"></i>Viết đánh giá của bạn
                    </h5>

                    @auth
                        <form action="{{ route('books.reviews.store', $book) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Chọn số sao</label>
                                <select name="rating" class="form-select rounded-3" required>
                                    <option value="5">5 sao — Tuyệt vời</option>
                                    <option value="4">4 sao — Rất hay</option>
                                    <option value="3">3 sao — Tạm ổn</option>
                                    <option value="2">2 sao — Chưa ưng ý</option>
                                    <option value="1">1 sao — Không hài lòng</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nhận xét</label>
                                <textarea name="comment" rows="3" class="form-control rounded-3" placeholder="Chia sẻ cảm nhận của bạn về cuốn sách này..." required>{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-ocean btn-sm px-4 py-2">
                                <i class="bi bi-send me-1"></i>Gửi đánh giá
                            </button>
                        </form>
                    @else
                        <p class="text-muted small mb-3">Vui lòng đăng nhập để gửi đánh giá sao và nhận xét cho cuốn sách này.</p>
                        <a href="{{ route('login') }}" class="btn btn-ocean btn-sm px-4">Đăng nhập ngay</a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                    <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">
                        Đánh giá từ bạn đọc ({{ $book->reviews->count() }})
                    </h5>

                    @forelse ($book->reviews as $review)
                        <div class="pb-3 mb-3 border-bottom border-light-subtle">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="small" style="color: var(--ocean-900);">{{ $review->user?->name ?? 'Bạn đọc' }}</strong>
                                <span class="small text-muted">{{ $review->created_at?->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="text-warning small mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <p class="text-secondary small mb-0">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Chưa có đánh giá nào. Hãy là người đầu tiên nhận xét cuốn sách này!</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Sách cùng thể loại --}}
        @if ($relatedBooks->isNotEmpty())
            <div>
                <h4 class="fw-bold mb-3" style="color: var(--ocean-900);">Sách Mới Cùng Thể Loại</h4>
                <div class="row g-4">
                    @foreach ($relatedBooks as $related)
                        <div class="col-6 col-md-3">
                            @include('components.book-card', ['book' => $related])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
