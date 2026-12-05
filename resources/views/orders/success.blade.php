@extends('layouts.app')

@section('title', 'Thanh Toán Thành Công — ' . $order->order_code)

@section('content')
    @php
        $isPaid = $order->payment_status === 'paid';
    @endphp

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-7">
                <div class="p-4 p-lg-5 rounded-5 glass-ocean text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-sm"
                         style="width: 82px; height: 82px; background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; font-size: 2.6rem;">
                        <i class="bi bi-check-lg"></i>
                    </div>

                    <h1 class="font-editorial fw-bold mb-2" style="color: var(--ocean-900);">
                        {{ $isPaid ? 'Thanh Toán Thành Công!' : 'Đặt Hàng Thành Công!' }}
                    </h1>
                    <p class="text-muted mb-4">
                        @if ($isPaid)
                            Cảm ơn bạn! Chúng tôi đã ghi nhận thanh toán cho đơn hàng <strong>{{ $order->order_code }}</strong> và sẽ sớm giao sách tới bạn.
                        @else
                            Cảm ơn bạn đã đặt sách tại <strong>Sóng Xanh Books</strong>. Đơn hàng <strong>{{ $order->order_code }}</strong> đang được xử lý.
                        @endif
                    </p>

                    <div class="p-4 rounded-4 bg-white bg-opacity-75 border text-start mb-4" style="border-color: var(--ocean-200) !important;">
                        <div class="d-grid gap-2 small">
                            <div class="d-flex justify-content-between border-bottom pb-2">
                                <span class="text-muted">Mã đơn hàng:</span>
                                <strong style="color: var(--ocean-700);">{{ $order->order_code }}</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2">
                                <span class="text-muted">Người nhận:</span>
                                <strong>{{ $order->customer_name }} — {{ $order->customer_phone }}</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2">
                                <span class="text-muted">Địa chỉ giao hàng:</span>
                                <strong class="text-end" style="max-width: 62%;">{{ $order->shipping_address }}</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2">
                                <span class="text-muted">Phương thức:</span>
                                <strong>{{ $order->payment_method === 'banking' ? 'Chuyển khoản ngân hàng (QR)' : 'Thanh toán khi nhận hàng (COD)' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2">
                                <span class="text-muted">Trạng thái thanh toán:</span>
                                @if ($isPaid)
                                    <span class="badge rounded-pill text-bg-success">Đã thanh toán</span>
                                @else
                                    <span class="badge rounded-pill text-bg-warning">Chưa thanh toán</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between pt-1">
                                <span class="fw-bold">Tổng tiền:</span>
                                <strong class="fs-5" style="color: var(--ocean-700);">{{ number_format((float) $order->total_amount, 0, ',', '.') }}đ</strong>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-ocean px-4 py-2">
                            <i class="bi bi-receipt me-2"></i>Xem chi tiết đơn hàng
                        </a>
                        <a href="{{ route('books.index') }}" class="btn btn-ocean-outline px-4 py-2">
                            <i class="bi bi-book me-2"></i>Tiếp tục mua sách
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-ocean-outline px-4 py-2">
                            Về trang chủ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
