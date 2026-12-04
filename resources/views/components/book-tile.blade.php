@php
    $finalPrice = $book->sale_price ?? $book->price;
    $hasDiscount = $book->sale_price && $book->sale_price < $book->price;
    $sold = (int) ($book->sold_count ?? 0);
@endphp

<div class="book-tile h-100 d-flex flex-column">
    <a href="{{ route('books.show', $book->slug) }}" class="book-tile-cover text-decoration-none">
        @if ($book->cover_image)
            <img src="{{ $book->cover_image }}" alt="{{ $book->title }}">
        @else
            <div class="d-flex flex-column align-items-center justify-content-center h-100 w-100 p-2 text-center" style="background: linear-gradient(155deg, #bae6fd 0%, #7dd3fc 100%);">
                <i class="bi bi-journal-bookmark-fill mb-1" style="font-size: 2.2rem; color: #0369a1;"></i>
                <span class="fw-bold" style="font-size: .72rem; color: #0c4a6e;">{{ \Illuminate\Support\Str::limit($book->title, 30) }}</span>
            </div>
        @endif
        @if ($hot)
            <span class="hot-badge"><i class="bi bi-fire"></i> Hot</span>
        @endif
        @if ($hasDiscount)
            <span class="sale-badge">-{{ round((($book->price - $book->sale_price) / $book->price) * 100) }}%</span>
        @endif
    </a>

    <a href="{{ route('books.show', $book->slug) }}" class="book-tile-title">
        {{ \Illuminate\Support\Str::limit($book->title, 38) }}
    </a>
    <div class="small text-center text-muted mb-1">{{ \Illuminate\Support\Str::limit($book->author, 26) }}</div>

    <div class="text-center mb-2">
        <span class="fw-bold" style="color: var(--ocean-700);">{{ number_format((float) $finalPrice, 0, ',', '.') }}đ</span>
        @if ($hasDiscount)
            <span class="small text-muted text-decoration-line-through ms-1">{{ number_format((float) $book->price, 0, ',', '.') }}đ</span>
        @endif
        @if ($hot)
            <div class="small" style="color:#ea580c;">Đã bán {{ $sold }}</div>
        @endif
    </div>

    <div class="mt-auto d-flex justify-content-between align-items-center px-1">
        <a href="{{ route('books.show', $book->slug) }}" class="small fw-bold text-decoration-none" style="color: var(--ink);">CHI TIẾT</a>
        @if ($book->stock_quantity > 0)
            <form action="{{ route('cart.add', $book) }}" method="POST">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="tile-order-btn"><i class="bi bi-cart-plus"></i> Đặt hàng</button>
            </form>
        @else
            <span class="small text-danger fw-semibold">Hết hàng</span>
        @endif
    </div>
</div>
