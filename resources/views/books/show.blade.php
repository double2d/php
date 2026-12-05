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
                <li class="breadcrumb-item"><a href="{{ route('books.index') }}" class="text-decoration-none">Kho sách</a></li>
                @if ($book->category)
                    <li class="breadcrumb-item">
                        <a href="{{ route('books.index', ['category' => $book->category->slug]) }}" class="text-decoration-none">
                            {{ $book->category->name }}
                        </a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($book->title, 45) }}</li>
            </ol>
        </nav>

        {{-- PHẦN 1: ẢNH BÌA + BẢNG THÔNG SỐ & ĐẶT HÀNG (GIỐNG BỐ CỤC MẪU) --}}
        <div class="row g-4 g-lg-5 align-items-start mb-5">
            {{-- Cột trái: Ảnh bìa lớn --}}
            <div class="col-md-5 col-lg-5">
                <div class="p-3 rounded-4 glass-ocean">
                    <div class="book-cover-box rounded-3 shadow-sm">
                        @if ($book->cover_image)
                            <img src="{{ $book->cover_image }}" alt="{{ $book->title }}">
                        @else
                            <div class="text-center p-4 d-flex flex-column align-items-center justify-content-center h-100 w-100" style="background: linear-gradient(155deg, #bae6fd 0%, #e0f2fe 55%, #f0f9ff 100%);">
                                <i class="bi bi-journal-bookmark-fill mb-3" style="font-size: 4.5rem; color: #0284c7;"></i>
                                <h4 class="font-editorial fw-bold text-center px-3" style="color: #0c4a6e;">{{ $book->title }}</h4>
                                <span class="text-muted small mt-1">{{ $book->author }}</span>
                            </div>
                        @endif

                        @if ($hasDiscount)
                            <span class="sale-badge fs-6 px-3 py-1">-{{ $discountPercent }}%</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Cột phải: Tiêu đề, khung thông số, nút đặt hàng & liên hệ --}}
            <div class="col-md-7 col-lg-7">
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

                <h1 class="font-editorial fw-bold mb-2" style="font-size: clamp(1.75rem, 3vw, 2.4rem); color: var(--ocean-900);">
                    {{ $book->title }}
                </h1>

                <div class="d-flex align-items-center gap-3 mb-3 small text-muted">
                    <span class="text-warning fw-semibold">
                        <i class="bi bi-star-fill"></i> {{ $avgRating > 0 ? $avgRating : '5.0' }}
                    </span>
                    <span>({{ $book->reviews->count() }} đánh giá)</span>
                </div>

                {{-- Khung thông số chi tiết giống ảnh mẫu --}}
                <div class="p-3 p-md-4 rounded-4 glass-ocean mb-4">
                    <div class="d-grid gap-2 small">
                        <div>Tác giả: <strong style="color: var(--ocean-900);">{{ $book->author }}</strong></div>
                        <div>Thể loại: <strong style="color: var(--ocean-900);">{{ $book->category?->name ?? 'Đang cập nhật' }}</strong></div>
                        <div>Mã ISBN: <strong style="color: var(--ocean-900);">{{ $book->isbn ?? 'Đang cập nhật' }}</strong></div>
                        <div>Số trang: <strong style="color: var(--ocean-900);">{{ $book->pages ? $book->pages . ' trang' : 'Đang cập nhật' }}</strong></div>
                        <div>Năm xuất bản: <strong style="color: var(--ocean-900);">{{ $book->published_year ?? 'Đang cập nhật' }}</strong></div>
                        <div>Nhà xuất bản: <strong style="color: var(--ocean-900);">{{ $book->supplier?->name ?? 'Đang cập nhật' }}</strong></div>
                        <div>Tình trạng sách: <strong class="text-primary">Sách mới 100% chính hãng</strong></div>
                    </div>
                </div>

                {{-- Giá bán --}}
                <div class="d-flex align-items-baseline gap-3 mb-3">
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

                {{-- Nút Đặt hàng + Liên hệ (Facebook & SĐT) giống ảnh mẫu --}}
                <div class="mb-3">
                    <div class="small fw-bold text-uppercase mb-2" style="color: var(--muted); letter-spacing: .5px;">Đặt sách &amp; Liên hệ</div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if ($book->stock_quantity > 0)
                            <form action="{{ route('cart.add', $book) }}" method="POST" class="d-flex flex-wrap align-items-center gap-2">
                                @csrf
                                <input type="number" name="quantity" value="1" min="1" max="{{ $book->stock_quantity }}" class="form-control text-center rounded-pill" style="width: 78px;">
                                <button type="submit" name="buy_now" value="1" class="btn btn-ocean px-4 py-2">
                                    <i class="bi bi-cart-check me-2"></i>Đặt hàng
                                </button>
                                <button type="submit" class="btn btn-ocean-outline px-3 py-2" title="Thêm vào giỏ hàng">
                                    <i class="bi bi-cart-plus me-1"></i>Thêm giỏ
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary rounded-pill px-4 py-2" disabled>Tạm hết hàng</button>
                        @endif

                        <a href="https://www.facebook.com/chinkhaaa" target="_blank" rel="noopener noreferrer" class="contact-icon-circle contact-fb-circle text-decoration-none" title="Tư vấn qua Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="tel:0888213445" class="contact-icon-circle contact-phone-circle text-decoration-none" title="Gọi tư vấn: 0888213445">
                            <i class="bi bi-telephone-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="small">
                    Trạng thái:
                    @if ($book->stock_quantity > 0)
                        <span class="text-success fw-bold">Còn {{ $book->stock_quantity }} cuốn trong kho</span>
                    @else
                        <span class="text-danger fw-bold">Hết hàng</span>
                    @endif
                </div>
            </div>
        </div>

        <hr class="section-divider">

        {{-- PHẦN 2: MÔ TẢ SÁCH (LẤY TỪ CỘT `description` TRONG BẢNG `books`) --}}
        <section class="mb-5">
            <h2 class="home-title mb-4" style="font-size: clamp(2rem, 3.6vw, 2.8rem);">Mô <span>Tả</span></h2>
            <div class="p-4 p-lg-5 rounded-4 glass-ocean">
                <div class="text-secondary mb-4" style="white-space: pre-line; line-height: 1.8; font-size: 1rem;">
                    {{ $book->description ?: 'Sách mới chính hãng được phát hành bởi ' . ($book->supplier?->name ?? 'nhà xuất bản uy tín') . '. Nội dung giới thiệu chi tiết đang được cập nhật.' }}
                </div>

                <div class="p-3 rounded-3 small" style="background: rgba(224, 242, 254, 0.75); border-left: 4px solid var(--ocean-600); color: var(--ocean-900);">
                    <i class="bi bi-patch-check-fill me-2 text-primary"></i>
                    Cam kết 100% sách mới nguyên seal từ <strong>{{ $book->supplier?->name ?? 'NXB đối tác' }}</strong>. Cần tư vấn thêm vui lòng gọi <strong>0888.213.445</strong> hoặc nhắn <a href="https://www.facebook.com/chinkhaaa" target="_blank" rel="noopener noreferrer" class="fw-bold text-decoration-none">Facebook Sóng Xanh</a>.
                </div>
            </div>
        </section>

        <hr class="section-divider">

        {{-- PHẦN 3: ĐÁNH GIÁ & BÌNH LUẬN --}}
        <section class="mb-5">
            <h2 class="home-title mb-4" style="font-size: clamp(2rem, 3.6vw, 2.8rem);">Đánh <span>Giá</span></h2>
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="p-4 rounded-4 glass-ocean">
                        <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">
                            <i class="bi bi-star-half me-2 text-warning"></i>Viết đánh giá của bạn
                        </h5>

                        @auth
                            @if ($hasReviewed)
                                <div class="p-3 rounded-3 small" style="background: rgba(224, 242, 254, 0.75); color: var(--ocean-900);">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>Bạn đã gửi đánh giá cho cuốn sách này. Cảm ơn bạn!
                                </div>
                            @elseif ($canReview)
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
                                <div class="p-3 rounded-3 small mb-3" style="background: rgba(224, 242, 254, 0.75); color: var(--ocean-900);">
                                    <i class="bi bi-bag-check-fill text-primary me-2"></i>Chỉ khách hàng <strong>đã mua và hoàn thành đơn hàng</strong> cho cuốn sách này mới có thể viết đánh giá.
                                </div>
                                <a href="{{ route('orders.index') }}" class="btn btn-ocean-outline btn-sm px-4">
                                    Kiểm tra đơn hàng của tôi
                                </a>
                            @endif
                        @else
                            <p class="text-muted small mb-3">Vui lòng đăng nhập bằng tài khoản đã mua cuốn sách này để gửi đánh giá.</p>
                            <a href="{{ route('login') }}" class="btn btn-ocean btn-sm px-4">Đăng nhập ngay</a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="p-4 rounded-4 glass-ocean">
                        <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">
                            Nhận xét từ bạn đọc ({{ $book->reviews->count() }})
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
        </section>

        {{-- PHẦN 4: GỢI Ý SÁCH CÙNG THỂ LOẠI --}}
        @if ($relatedBooks->isNotEmpty())
            <hr class="section-divider">
            <section>
                <div class="home-head">
                    <h2 class="home-title" style="font-size: clamp(2rem, 3.6vw, 2.8rem);">Gợi <span>Ý</span></h2>
                    <a href="{{ route('books.index', ['category' => $book->category?->slug]) }}" class="home-more">
                        XEM THÊM <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
                <div class="row g-4">
                    @foreach ($relatedBooks as $related)
                        <div class="col-6 col-md-3">
                            @include('components.book-tile', ['book' => $related, 'hot' => false])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
