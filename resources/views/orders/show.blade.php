@extends('layouts.app')

@section('title', 'Chi Tiết Đơn ' . $order->order_code . ' — Sóng Xanh Books')

@section('content')
    @php
        $statusLabels = [
            'pending' => ['Chờ xác nhận', 'warning'],
            'confirmed' => ['Đã xác nhận', 'info'],
            'shipping' => ['Đang giao hàng', 'primary'],
            'completed' => ['Hoàn thành', 'success'],
            'cancelled' => ['Đã hủy', 'secondary'],
        ];
        [$label, $badge] = $statusLabels[$order->status] ?? [$order->status, 'secondary'];
    @endphp

    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <span class="section-pill mb-2">Chi tiết đơn hàng</span>
                <h2 class="fw-bold mb-0" style="color: var(--ocean-900);">
                    Đơn hàng #{{ $order->order_code }}
                    <span class="badge rounded-pill text-bg-{{ $badge }} fs-6 ms-2">{{ $label }}</span>
                </h2>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('orders.index') }}" class="btn btn-ocean-outline btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i>Danh sách đơn
                </a>
                @if ($order->payment_method === 'banking' && $order->payment_status === 'unpaid' && $order->status !== 'cancelled')
                    <a href="{{ route('orders.payment', $order) }}" class="btn btn-ocean btn-sm px-3">
                        <i class="bi bi-qr-code-scan me-1"></i>Quét mã thanh toán
                    </a>
                @endif
                @if ($order->status === 'pending')
                    <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            Hủy đơn hàng
                        </button>
                    </form>
                @endif
                <form action="{{ route('orders.reorder', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-ocean-outline btn-sm px-3">
                        <i class="bi bi-arrow-repeat me-1"></i>Mua lại đơn này
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                    <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Thông tin nhận hàng</h5>
                    <ul class="list-unstyled d-grid gap-2 small mb-0">
                        <li><strong>Người nhận:</strong> {{ $order->customer_name }}</li>
                        <li><strong>Email:</strong> {{ $order->customer_email }}</li>
                        <li><strong>Điện thoại:</strong> {{ $order->customer_phone }}</li>
                        <li><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</li>
                        <li><strong>Thanh toán:</strong> {{ strtoupper($order->payment_method) }} ({{ $order->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }})</li>
                        @if ($order->note)
                            <li><strong>Ghi chú:</strong> {{ $order->note }}</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                    <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Danh sách sách đã đặt</h5>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sách</th>
                                    <th>Đơn giá</th>
                                    <th>SL</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            @if ($item->book)
                                                <a href="{{ route('books.show', $item->book->slug) }}" class="fw-semibold text-decoration-none" style="color: var(--ocean-900);">
                                                    {{ $item->book->title }}
                                                </a>
                                            @else
                                                Sách không còn tồn tại
                                            @endif
                                        </td>
                                        <td>{{ number_format((float) $item->price, 0, ',', '.') }}đ</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="text-end fw-bold">{{ number_format((float) ($item->price * $item->quantity), 0, ',', '.') }}đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Tổng cộng:</td>
                                    <td class="text-end fs-5 fw-bold" style="color: var(--ocean-700);">
                                        {{ number_format((float) $order->total_amount, 0, ',', '.') }}đ
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
