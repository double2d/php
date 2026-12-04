@extends('layouts.app')

@section('title', 'Giỏ Hàng — Sóng Xanh Books')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="section-pill mb-2"><i class="bi bi-bag-heart me-1"></i>Giỏ hàng của bạn</span>
                <h2 class="fw-bold mb-0" style="color: var(--ocean-900);">Giỏ Hàng Sách Mới</h2>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-ocean-outline btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i>Tiếp tục chọn sách
            </a>
        </div>

        @if ($items->isEmpty())
            <div class="p-5 rounded-5 bg-white text-center shadow-sm border" style="border-color: var(--ocean-100) !important;">
                <i class="bi bi-bag-x fs-1 text-primary d-block mb-3"></i>
                <h5 class="fw-bold">Giỏ hàng đang trống</h5>
                <p class="text-muted small mb-4">Hãy khám phá tủ sách mới để thêm những cuốn sách yêu thích vào giỏ nhé.</p>
                <a href="{{ route('books.index') }}" class="btn btn-ocean px-4 py-2">Khám phá sách ngay</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sách</th>
                                        <th>Đơn giá</th>
                                        <th style="width: 150px;">Số lượng</th>
                                        <th>Thành tiền</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        @php
                                            $unitPrice = $item->book->sale_price ?? $item->book->price;
                                            $subTotal = $unitPrice * $item->quantity;
                                        @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('books.show', $item->book->slug) }}" class="fw-bold text-decoration-none" style="color: var(--ocean-900);">
                                                    {{ $item->book->title }}
                                                </a>
                                                <div class="small text-muted">{{ $item->book->author }}</div>
                                            </td>
                                            <td class="fw-semibold" style="color: var(--ocean-700);">
                                                {{ number_format((float) $unitPrice, 0, ',', '.') }}đ
                                            </td>
                                            <td>
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $item->book->stock_quantity) }}" class="form-control form-control-sm text-center">
                                                    <button type="submit" class="btn btn-ocean-outline btn-sm" title="Cập nhật">
                                                        <i class="bi bi-check2"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="fw-bold">{{ number_format((float) $subTotal, 0, ',', '.') }}đ</td>
                                            <td class="text-end">
                                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Xóa">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-200) !important;">
                        <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Tóm tắt đơn hàng</h5>
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Tổng số lượng:</span>
                            <strong class="text-dark">{{ $items->sum('quantity') }} cuốn</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="fw-semibold">Tạm tính:</span>
                            <span class="fs-5 fw-bold" style="color: var(--ocean-700);">{{ number_format((float) $total, 0, ',', '.') }}đ</span>
                        </div>

                        @auth
                            <a href="{{ route('checkout') }}" class="btn btn-ocean w-100 py-2">
                                <i class="bi bi-bag-check me-2"></i>Tiến hành đặt hàng
                            </a>
                        @else
                            <p class="small text-muted mb-3">Vui lòng đăng nhập để hoàn tất đặt hàng (giỏ hàng của bạn sẽ được giữ nguyên).</p>
                            <a href="{{ route('login') }}" class="btn btn-ocean w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập để đặt hàng
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
