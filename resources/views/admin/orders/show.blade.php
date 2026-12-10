@extends('layouts.admin')

@section('title', 'Chi tiết đơn ' . $order->order_code . ' — Admin')

@section('content')
    @php
        $statusMap = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'shipping' => 'Đang giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h3 class="fw-bold mb-0">Đơn hàng #{{ $order->order_code }}</h3>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-printer me-1"></i>In hóa đơn
            </button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">Quay lại</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">Thông tin khách hàng</div>
                <div class="card-body small d-grid gap-2">
                    <div><strong>Người nhận:</strong> {{ $order->customer_name }}</div>
                    <div><strong>Email:</strong> {{ $order->customer_email }}</div>
                    <div><strong>Điện thoại:</strong> {{ $order->customer_phone }}</div>
                    <div><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</div>
                    <div><strong>Ghi chú:</strong> {{ $order->note ?: 'Không có' }}</div>
                    <div><strong>Ngày đặt:</strong> {{ $order->created_at?->format('d/m/Y H:i') }}</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm no-print">
                <div class="card-header bg-white fw-bold">Xử lý đơn hàng</div>
                <div class="card-body d-grid gap-3">
                    <div>
                        <label class="form-label small fw-semibold">Trạng thái hiện tại: <span class="badge text-bg-primary">{{ $statusMap[$order->status] ?? $order->status }}</span></label>
                        @if (! empty($nextStatuses))
                            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm">
                                    @foreach ($nextStatuses as $st)
                                        <option value="{{ $st }}">{{ $statusMap[$st] ?? $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm text-nowrap">Cập nhật</button>
                            </form>
                        @else
                            <div class="small text-muted">Đơn hàng đã ở trạng thái cuối, không thể chuyển tiếp.</div>
                        @endif
                    </div>

                    <form action="{{ route('admin.orders.updatePaymentStatus', $order) }}" method="POST" class="d-flex gap-2 align-items-end">
                        @csrf
                        @method('PATCH')
                        <div class="flex-grow-1">
                            <label class="form-label small fw-semibold">Trạng thái thanh toán ({{ strtoupper($order->payment_method) }})</label>
                            <select name="payment_status" class="form-select form-select-sm">
                                <option value="unpaid" @selected($order->payment_status === 'unpaid')>Chưa thanh toán</option>
                                <option value="paid" @selected($order->payment_status === 'paid')>Đã thanh toán</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline-success btn-sm">Lưu TT</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Chi tiết sản phẩm</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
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
                                    <td class="fw-semibold">{{ $item->book?->title ?? 'Sách đã xóa' }}</td>
                                    <td>{{ number_format((float) $item->price, 0, ',', '.') }}đ</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold">{{ number_format((float) ($item->price * $item->quantity), 0, ',', '.') }}đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Tổng cộng:</td>
                                <td class="text-end fs-5 fw-bold text-primary">{{ number_format((float) $order->total_amount, 0, ',', '.') }}đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
