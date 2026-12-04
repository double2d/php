@extends('layouts.app')

@section('title', 'Đặt Hàng — Sóng Xanh Books')

@section('content')
    <div class="container py-4">
        <span class="section-pill mb-2"><i class="bi bi-truck me-1"></i>Thanh toán &amp; Giao hàng</span>
        <h2 class="fw-bold mb-4" style="color: var(--ocean-900);">Xác Nhận Đặt Hàng</h2>

        <form action="{{ route('checkout.place') }}" method="POST">
            @csrf
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                        <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Thông tin người nhận</h5>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" class="form-control rounded-3" required>
                            @error('customer_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email) }}" class="form-control rounded-3" required>
                                @error('customer_email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" class="form-control rounded-3" required>
                                @error('customer_phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" rows="2" class="form-control rounded-3" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            @error('shipping_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Phương thức thanh toán</label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="p-3 rounded-3 border d-flex align-items-center gap-2 cursor-pointer w-100" style="background:var(--ocean-50);">
                                        <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')>
                                        <span><strong>COD</strong> — Thanh toán khi nhận sách</span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="p-3 rounded-3 border d-flex align-items-center gap-2 cursor-pointer w-100" style="background:var(--ocean-50);">
                                        <input type="radio" name="payment_method" value="banking" @checked(old('payment_method') === 'banking')>
                                        <span><strong>Banking</strong> — Chuyển khoản ngân hàng</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-semibold">Ghi chú đơn hàng</label>
                            <textarea name="note" rows="2" class="form-control rounded-3" placeholder="Ví dụ: Giao giờ hành chính...">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-200) !important;">
                        <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Sách trong đơn ({{ $items->sum('quantity') }})</h5>
                        <div class="d-grid gap-2 mb-3">
                            @foreach ($items as $item)
                                @php $unitPrice = $item->book->sale_price ?? $item->book->price; @endphp
                                <div class="d-flex justify-content-between align-items-start small pb-2 border-bottom border-light-subtle">
                                    <div>
                                        <div class="fw-semibold">{{ $item->book->title }}</div>
                                        <div class="text-muted">SL: {{ $item->quantity }} × {{ number_format((float) $unitPrice, 0, ',', '.') }}đ</div>
                                    </div>
                                    <strong style="color: var(--ocean-700);">{{ number_format((float) ($unitPrice * $item->quantity), 0, ',', '.') }}đ</strong>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">Tổng thanh toán:</span>
                            <span class="fs-4 fw-bold" style="color: var(--ocean-700);">{{ number_format((float) $total, 0, ',', '.') }}đ</span>
                        </div>

                        <button type="submit" class="btn btn-ocean w-100 py-2">
                            <i class="bi bi-check2-circle me-2"></i>Xác nhận đặt hàng
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
