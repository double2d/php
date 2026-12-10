@extends('layouts.admin')

@section('title', 'Quản lý Đơn hàng — Admin')

@section('content')
    @php
        $statusMap = [
            'pending' => ['Chờ xác nhận', 'warning'],
            'confirmed' => ['Đã xác nhận', 'info'],
            'shipping' => ['Đang giao', 'primary'],
            'completed' => ['Hoàn thành', 'success'],
            'cancelled' => ['Đã hủy', 'secondary'],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Quản lý Đơn hàng</h3>
        <a href="{{ route('admin.orders.exportCsv', request()->query()) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Xuất CSV
        </a>
    </div>

    <form action="{{ route('admin.orders.index') }}" method="GET" class="card border-0 shadow-sm mb-4">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tìm kiếm</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Mã đơn, tên, SĐT...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Trạng thái đơn</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    @foreach ($statusMap as $k => [$lbl, $clr])
                        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Thanh toán</label>
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="unpaid" @selected(request('payment_status') === 'unpaid')>Chưa thanh toán</option>
                    <option value="paid" @selected(request('payment_status') === 'paid')>Đã thanh toán</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Từ ngày</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Đến ngày</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-primary btn-sm">Lọc</button>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php [$lbl, $clr] = $statusMap[$order->status] ?? [$order->status, 'secondary']; @endphp
                        <tr>
                            <td class="fw-bold text-primary">{{ $order->order_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $order->customer_name }}</div>
                                <div class="text-muted">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="fw-bold">{{ number_format((float) $order->total_amount, 0, ',', '.') }}đ</td>
                            <td>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ strtoupper($order->payment_method) }} • {{ $order->payment_status === 'paid' ? 'Đã TT' : 'Chưa TT' }}
                                </span>
                            </td>
                            <td><span class="badge text-bg-{{ $clr }}">{{ $lbl }}</span></td>
                            <td class="text-muted">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Không có đơn hàng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
