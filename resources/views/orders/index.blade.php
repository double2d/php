@extends('layouts.app')

@section('title', 'Đơn Hàng Của Tôi — Sóng Xanh Books')

@section('content')
    @php
        $statusLabels = [
            'pending' => ['Chờ xác nhận', 'warning'],
            'confirmed' => ['Đã xác nhận', 'info'],
            'shipping' => ['Đang giao hàng', 'primary'],
            'completed' => ['Hoàn thành', 'success'],
            'cancelled' => ['Đã hủy', 'secondary'],
        ];
    @endphp

    <div class="container py-4">
        <span class="section-pill mb-2"><i class="bi bi-receipt me-1"></i>Lịch sử mua sắm</span>
        <h2 class="fw-bold mb-3" style="color: var(--ocean-900);">Đơn Hàng Của Tôi</h2>

        {{-- Lọc theo trạng thái --}}
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('orders.index') }}" class="category-chip {{ ! request('status') ? 'active' : '' }}">
                Tất cả
            </a>
            @foreach ($statusLabels as $key => [$label, $badge])
                <a href="{{ route('orders.index', ['status' => $key]) }}" class="category-chip {{ request('status') === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <div class="p-5 rounded-4 bg-white text-center shadow-sm border" style="border-color: var(--ocean-100) !important;">
                <i class="bi bi-box-seam fs-1 text-primary d-block mb-2"></i>
                <h5 class="fw-bold">Bạn chưa có đơn hàng nào</h5>
                <p class="text-muted small mb-3">Hãy chọn cho mình những cuốn sách mới thật hay nhé!</p>
                <a href="{{ route('books.index') }}" class="btn btn-ocean btn-sm px-4">Khám phá tủ sách</a>
            </div>
        @else
            <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Số lượng</th>
                                <th>Tổng tiền</th>
                                <th>Thanh toán</th>
                                <th>Trạng thái</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                @php
                                    [$label, $badge] = $statusLabels[$order->status] ?? [$order->status, 'secondary'];
                                @endphp
                                <tr>
                                    <td class="fw-bold" style="color: var(--ocean-700);">{{ $order->order_code }}</td>
                                    <td class="small text-muted">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->items->sum('quantity') }} cuốn</td>
                                    <td class="fw-bold">{{ number_format((float) $order->total_amount, 0, ',', '.') }}đ</td>
                                    <td class="small">{{ strtoupper($order->payment_method) }}</td>
                                    <td><span class="badge rounded-pill text-bg-{{ $badge }}">{{ $label }}</span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-ocean-outline btn-sm px-3">
                                                Chi tiết
                                            </a>
                                            <form action="{{ route('orders.reorder', $order) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-ocean btn-sm px-3" title="Thêm lại các sách của đơn này vào giỏ">
                                                    <i class="bi bi-arrow-repeat me-1"></i>Mua lại
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection
