@extends('layouts.app')

@section('title', 'Sóng Xanh Books — Bán Sách Mới Chính Hãng')

@section('content')
    @php
        // Bạn có thể dán URL ảnh vào biến $heroImageUrl bên dưới,
        // hoặc chép file ảnh tên banner.jpg / banner.png / banner.webp vào thư mục: public/images/hero/
        $heroImageUrl = 'https://i.pinimg.com/1200x/94/75/9c/94759cc3fba80b402faffeb342b6b3a3.jpg';

        if ($heroImageUrl === '') {
            foreach (['banner.jpg', 'banner.jpeg', 'banner.png', 'banner.webp'] as $candidate) {
                if (file_exists(public_path('images/hero/' . $candidate))) {
                    $heroImageUrl = asset('images/hero/' . $candidate);
                    break;
                }
            }
        }
        if ($heroImageUrl === '') {
            $heroImageUrl = asset('images/hero/hero-book.svg');
        }
    @endphp

    {{-- 1. HERO SECTION --}}
    <section class="hero-ocean pt-4 pb-4">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="section-pill mb-3">
                        <i class="bi bi-water me-1"></i>Nhà sách trực tuyến • 100% Sách mới
                    </span>
                    <h1 class="mb-3" style="color: var(--ocean-900); line-height: 1.02;">
                        <span class="font-script d-block fs-1 mb-1" style="color: var(--ocean-600);">dám</span>
                        <span class="font-editorial d-block fw-bold" style="font-size: clamp(3.4rem, 6vw, 4.8rem); color: var(--ocean-700); letter-spacing: -0.5px;">Bán</span>
                        <span class="font-editorial d-block fw-bold" style="font-size: clamp(3.4rem, 6vw, 4.8rem); color: var(--ocean-700); letter-spacing: -0.5px;">Sách</span>
                        <span class="d-flex align-items-baseline gap-2 mt-1 flex-wrap">
                            <span class="font-script fs-1" style="color: var(--ocean-600);">mới</span>
                            <span class="font-editorial fw-bold" style="font-size: clamp(2.2rem, 4vw, 3.2rem); color: var(--ocean-900);">Tử Tế</span>
                        </span>
                    </h1>
                    <p class="mb-4" style="color: var(--muted); font-size: 1.02rem; line-height: 1.65;">
                        <strong>Sóng Xanh Books</strong> tin rằng mỗi cuốn sách mới đều mở ra một hành trình tri thức trọn vẹn.
                        100% sách chính hãng từ các nhà xuất bản uy tín, đặt mua nhanh chóng và giao tận tay bạn.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('books.index') }}" class="btn btn-ocean px-4 py-2">
                            <i class="bi bi-collection me-2"></i>Vào Kho sách
                        </a>
                        <a href="{{ route('books.index', ['sort' => 'newest']) }}" class="btn btn-ocean-outline px-4 py-2">
                            <i class="bi bi-stars me-2"></i>Sách mới nhất
                        </a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="btn btn-ocean-outline px-4 py-2">
                                <i class="bi bi-receipt me-2"></i>Đơn hàng
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="hero-organic-wrap">
                        <div class="hero-organic-ring"></div>
                        <div class="hero-organic-frame">
                            <img src="{{ $heroImageUrl }}" alt="Sóng Xanh Books - Không gian sách mới">
                        </div>

                        {{-- Nhãn kính mờ nổi góc dưới --}}
                        <div class="glass-ocean rounded-4 px-3 py-2 position-absolute bottom-0 end-0 m-2 m-md-3 d-flex align-items-center gap-2" style="z-index: 2;">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:34px;height:34px;background:var(--ocean-600);color:#fff;">
                                <i class="bi bi-patch-check-fill"></i>
                            </span>
                            <div class="small lh-sm">
                                <div class="fw-bold" style="color:var(--ocean-900);">100% Sách Mới</div>
                                <div class="text-muted" style="font-size:0.75rem;">Chính hãng từ NXB</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sóng biển nhẹ phân tách Hero --}}
        <svg class="wave-divider mt-3" viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path fill="#eef7ff" d="M0,28 C280,64 560,0 840,30 C1120,60 1280,18 1440,34 L1440,60 L0,60 Z"></path>
        </svg>
    </section>


    {{-- 2. THỂ LOẠI & XU HƯỚNG (phẳng, không khung) --}}
    <section class="container home-section">
        <div class="home-head">
            <h2 class="home-title">Khám Phá <span>Thể Loại</span></h2>
            <a href="{{ route('books.index') }}" class="home-more">XEM THÊM <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach ($categories as $category)
                <a href="{{ route('books.index', ['category' => $category->slug]) }}" class="category-chip">
                    <i class="bi bi-bookmark-heart-fill" style="color: var(--ocean-600);"></i>
                    <span>{{ $category->name }}</span>
                    <span class="badge rounded-pill" style="background:var(--ocean-600);color:#fff;">{{ $category->books_count }}</span>
                </a>
            @endforeach
        </div>
        @if ($tags->isNotEmpty())
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-bold me-1" style="color: var(--ocean-900);">XU HƯỚNG:</span>
                @foreach ($tags as $tag)
                    <a href="{{ route('books.index', ['tag' => $tag->slug]) }}" class="small fw-semibold text-decoration-none" style="color: var(--ocean-700);">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <div class="container"><hr class="section-divider"></div>

    {{-- 3. MỘT CHÚT VỀ NHÀ SÁCH (chữ trái + ảnh phá cách phải) + SỐ LIỆU XUỐNG DƯỚI --}}
    @php
        // Bạn có thể dán URL ảnh mục Giới thiệu vào biến $aboutImageUrl bên dưới,
        // hoặc chép file ảnh tên about.jpg / about.png / about.webp vào thư mục: public/images/about/
        $aboutImageUrl = 'https://img.magnific.com/vector-cao-cap/hinh-anh-vector-meo-con-de-thuong-cho-sach-truyen-va-trang-to-mau_925324-3604.jpg';

        if ($aboutImageUrl === '') {
            foreach (['about.jpg', 'about.jpeg', 'about.png', 'about.webp'] as $candidate) {
                if (file_exists(public_path('images/about/' . $candidate))) {
                    $aboutImageUrl = asset('images/about/' . $candidate);
                    break;
                }
            }
        }
        if ($aboutImageUrl === '') {
            $aboutImageUrl = asset('images/about/about-book.svg');
        }
    @endphp

    <section class="container home-section">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-5">
                <div class="font-script fs-1 mb-1" style="color: var(--ocean-600);">một chút về</div>
                <h2 class="home-title mb-3" style="font-size: clamp(2.8rem, 4.8vw, 3.8rem);">Sóng Xanh <span>Books</span></h2>
                <p class="text-secondary mb-4" style="line-height: 1.7;">
                    Mỗi cuốn sách tại Sóng Xanh đều là sách mới chính hãng, được chọn lọc từ các nhà xuất bản uy tín
                    và cập nhật tồn kho minh bạch theo thời gian thực.
                </p>
                <a href="{{ route('books.index') }}" class="btn btn-ocean px-4 py-2">Vào Kho sách</a>
            </div>
            <div class="col-lg-7">
                <div class="about-art-wrap">
                    <div class="about-art-back"></div>
                    <div class="about-art-frame">
                        <img src="{{ $aboutImageUrl }}" alt="Không gian Sóng Xanh Books">
                    </div>
                </div>
            </div>
        </div>

        {{-- 4 con số thống kê đưa xuống bên dưới --}}
        <div class="row g-4 text-center pt-3">
            @foreach ([
                ['books_count', 'ĐẦU SÁCH MỚI'],
                ['categories_count', 'THỂ LOẠI'],
                ['suppliers_count', 'NXB ĐỐI TÁC'],
                ['reviews_count', 'ĐÁNH GIÁ'],
            ] as [$key, $label])
                <div class="col-6 col-md-3">
                    <div class="stat-num">{{ $stats[$key] }}</div>
                    <div class="stat-label">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="container"><hr class="section-divider"></div>

    {{-- 4. SÁCH HOT: TOP 6 LƯỢT BÁN CAO NHẤT --}}
    <section class="container home-section">
        <div class="home-head">
            <h2 class="home-title">Sách <span>Hot</span></h2>
            <a href="{{ route('books.index', ['sort' => 'bestseller']) }}" class="home-more">XEM THÊM <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="row g-4">
            @forelse ($featuredBooks as $book)
                <div class="col-6 col-md-4 col-lg-2">
                    @include('components.book-tile', ['book' => $book, 'hot' => true])
                </div>
            @empty
                <div class="col-12 text-muted">Chưa có dữ liệu lượt bán.</div>
            @endforelse
        </div>
    </section>

    <div class="container"><hr class="section-divider"></div>

    {{-- 5. SÁCH MỚI: TOP 10% NĂM XUẤT BẢN MỚI NHẤT --}}
    <section class="container home-section">
        <div class="home-head">
            <h2 class="home-title">Sách <span>Mới</span></h2>
            <a href="{{ route('books.index', ['sort' => 'newest']) }}" class="home-more">XEM THÊM <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="row g-4">
            @forelse ($newBooks as $book)
                <div class="col-6 col-md-4 col-lg-2">
                    @include('components.book-tile', ['book' => $book, 'hot' => false])
                </div>
            @empty
                <div class="col-12 text-muted">Chưa có sách mới.</div>
            @endforelse
        </div>
    </section>

    {{-- 6. KHÁCH HÀNG --}}
    @if ($reviews->isNotEmpty())
        <div class="container"><hr class="section-divider"></div>
        <section class="container home-section">
            <div class="home-head">
                <h2 class="home-title">Khách <span>Hàng</span></h2>
            </div>
            <div class="row g-4">
                @foreach ($reviews as $review)
                    <div class="col-md-6 col-lg-4">
                        <div class="review-note h-100 d-flex flex-column">
                            <div class="text-warning small mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <p class="text-secondary flex-grow-1 mb-3">"{{ \Illuminate\Support\Str::limit($review->comment, 140) }}"</p>
                            <div class="fw-bold small" style="color: var(--ocean-900);">{{ $review->user?->name ?? 'Bạn đọc' }}</div>
                            @if ($review->book)
                                <a href="{{ route('books.show', $review->book->slug) }}" class="small text-decoration-none" style="color: var(--ocean-600);">
                                    {{ \Illuminate\Support\Str::limit($review->book->title, 32) }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
