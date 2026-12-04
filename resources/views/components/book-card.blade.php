@php
    $finalPrice = $book->sale_price ?? $book->price;
    $hasDiscount = $book->sale_price && $book->sale_price < $book->price;
    $discountPercent = $hasDiscount ? round((($book->price - $book->sale_price) / $book->price) * 100) : 0;
    $avgRating = round((float) ($book->reviews_avg_rating ?? 0), 1);
@endphp

<div class="book-card h-100 d-flex flex-column">
    <a href="{{ route('books.show', $book->slug) }}" class="book-cover-box text-decoration-none">
        @if ($book->cover_image)
            <img src="{{ $book->cover_image }}" alt="{{ $book->title }}">
        @else
            <div class="text-center p-3 d-flex flex-column align-items-center justify-content-center h-100 w-100" style="background: linear-gradient(155deg, #bae6fd 0%, #e0f2fe 55%, #f0f9ff 100%);">
                <i class="bi bi-journal-bookmark-fill mb-2" style="font-size: 2.6rem; color: #0284c7;"></i>
                <span class="fw-bold small text-center px-2" style="color: #0c4a6e;">{{ \Illuminate\Support\Str::limit($book->title, 36) }}</span>
                <span class="text-muted mt-1" style="font-size: 0.72rem;">{{ $book->author }}</span>
            </div>
        @endif

        @if ($hasDiscount)
            <span class="badge rounded-pill bg-danger position-absolute top-0 start-0 m-2 px-2 py-1">
                -{{ $discountPercent }}%
            </span>
        @endif

        @if ($book->is_featured)
            <span class="badge rounded-pill position-absolute top-0 end-0 m-2 px-2 py-1" style="background:#0284c7;">
                <i class="bi bi-stars me-1"></i>Nổi bật
            </span>
        @endif
    </a>

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
            <span class="small fw-semibold" style="color: var(--ocean-600);">{{ $book->category?->name ?? 'Sách mới' }}</span>
            @if ($avgRating > 0)
                <span class="small text-warning fw-semibold">
                    <i class="bi bi-star-fill"></i> {{ $avgRating }}
                </span>
            @endif
        </div>

        <a href="{{ route('books.show', $book->slug) }}" class="text-decoration-none text-dark fw-bold mb-1" style="font-size: 0.96rem; line-height: 1.35;">
            {{ \Illuminate\Support\Str::limit($book->title, 48) }}
        </a>

        <div class="small text-muted mb-2">{{ $book->author }}</div>

        @if ($book->tags->isNotEmpty())
            <div class="d-flex flex-wrap gap-1 mb-2">
                @foreach ($book->tags->take(2) as $tag)
                    <span class="badge rounded-pill fw-normal" style="background:#e0f2fe;color:#0369a1;font-size:0.7rem;">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="mt-auto pt-2 border-top border-light-subtle">
            <div class="d-flex align-items-baseline gap-2 mb-2">
                <span class="fw-bold fs-6" style="color: var(--ocean-700);">
                    {{ number_format((float) $finalPrice, 0, ',', '.') }}đ
                </span>
                @if ($hasDiscount)
                    <span class="small text-muted text-decoration-line-through">
                        {{ number_format((float) $book->price, 0, ',', '.') }}đ
                    </span>
                @endif
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('books.show', $book->slug) }}" class="btn btn-ocean-outline btn-sm flex-grow-1">
                    Chi tiết
                </a>
                @if ($book->stock_quantity > 0)
                    <form action="{{ route('cart.add', $book) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-ocean btn-sm px-3" title="Thêm vào giỏ hàng">
                            <i class="bi bi-cart-plus"></i>
                        </button>
                    </form>
                @else
                    <button class="btn btn-secondary btn-sm rounded-pill px-3" disabled>Hết</button>
                @endif
            </div>
        </div>
    </div>
</div>
