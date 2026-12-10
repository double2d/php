@extends('layouts.app')

@section('title', 'Thanh Toán Chuyển Khoản — ' . $order->order_code)

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="p-4 p-lg-5 rounded-5 glass-ocean">
                    <div class="text-center mb-4">
                        <span class="section-pill mb-2"><i class="bi bi-qr-code-scan me-1"></i>Thanh toán VietQR</span>
                        <h2 class="font-editorial fw-bold mb-1" style="color: var(--ocean-900);">
                            Quét Mã Ngân Hàng Để Thanh Toán
                        </h2>
                        <p class="text-muted small mb-0">
                            Mở ứng dụng ngân hàng bất kỳ, quét mã QR bên dưới (số tiền và nội dung đã được điền sẵn).
                        </p>
                    </div>

                    <div class="row g-4 align-items-center">
                        {{-- Cột trái: Mã QR --}}
                        <div class="col-md-5 text-center">
                            <div class="p-3 rounded-4 bg-white shadow-sm d-inline-block border" style="border-color: var(--ocean-200) !important;">
                                <img src="{{ $qrUrl }}" alt="Mã QR thanh toán {{ $order->order_code }}" class="img-fluid rounded-3" style="max-width: 280px;">
                            </div>
                            <div class="mt-2 small text-muted">
                                <i class="bi bi-clock me-1 text-primary"></i>Thời gian giữ đơn: <strong id="qr-countdown" class="text-primary">15:00</strong>
                            </div>
                            @if ($sepayConfigured)
                                <div id="sepay-status" class="mt-2 small fw-semibold text-primary">
                                    <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                                    Đang chờ tín hiệu chuyển khoản từ MB Bank...
                                </div>
                            @endif
                        </div>

                        {{-- Cột phải: Thông tin chuyển khoản + Nút xác nhận --}}
                        <div class="col-md-7">
                            <div class="p-4 rounded-4 bg-white bg-opacity-75 border mb-4" style="border-color: var(--ocean-200) !important;">
                                <h6 class="fw-bold mb-3" style="color: var(--ocean-900);">Thông tin chuyển khoản</h6>
                                <div class="d-grid gap-2 small">
                                    <div class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Ngân hàng:</span>
                                        <strong style="color: var(--ocean-900);">{{ $bankInfo['bank_name'] }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Số tài khoản:</span>
                                        <strong class="font-monospace" style="color: var(--ocean-700);">{{ $bankInfo['account_no'] }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Chủ tài khoản:</span>
                                        <strong>{{ $bankInfo['account_name'] }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom pb-2">
                                        <span class="text-muted">Số tiền:</span>
                                        <strong class="fs-5" style="color: var(--ocean-700);">{{ number_format($amount, 0, ',', '.') }}đ</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-1">
                                        <span class="text-muted">Nội dung CK:</span>
                                        <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: var(--ocean-100); color: var(--ocean-900); font-size: 0.85rem;">
                                            {{ $order->order_code }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('orders.confirmPayment', $order) }}" method="POST" class="d-grid gap-2">
                                @csrf
                                <button type="submit" class="btn btn-ocean py-2 fs-6">
                                    <i class="bi bi-check2-circle me-2"></i>Tôi đã thanh toán xong
                                </button>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-ocean-outline py-2">
                                    Thanh toán sau (Xem chi tiết đơn)
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        let seconds = 15 * 60;
        const el = document.getElementById('qr-countdown');
        if (!el) return;
        const timer = setInterval(function () {
            seconds--;
            if (seconds <= 0) {
                clearInterval(timer);
                el.textContent = '00:00';
                return;
            }
            const m = String(Math.floor(seconds / 60)).padStart(2, '0');
            const s = String(seconds % 60).padStart(2, '0');
            el.textContent = m + ':' + s;
        }, 1000);

        @if ($sepayConfigured)
            const checkUrl = @json(route('orders.checkPayment', $order));
            const pollTimer = setInterval(async function () {
                try {
                    const res = await fetch(checkUrl, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.paid && data.redirect_url) {
                        clearInterval(pollTimer);
                        window.location.href = data.redirect_url;
                    }
                } catch (e) {}
            }, 3000);
        @endif
    })();
</script>
@endpush
