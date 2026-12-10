@extends('layouts.admin')

@section('title', 'Báo cáo Doanh thu & Tồn kho — Admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="fw-bold mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Báo cáo Doanh thu &amp; Tồn kho</h3>
        <a href="{{ route('admin.reports.exportCsv', ['from_date' => $fromDate, 'to_date' => $toDate]) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Xuất CSV Doanh thu
        </a>
    </div>

    <form action="{{ route('admin.reports.index') }}" method="GET" class="card border-0 shadow-sm mb-4">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Từ ngày</label>
                <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Đến ngày</label>
                <input type="date" name="to_date" value="{{ $toDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Xem báo cáo</button>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="small text-muted">Doanh thu (đơn hợp lệ)</div>
                <div class="fs-4 fw-bold text-success">{{ number_format($totalRevenue, 0, ',', '.') }}đ</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="small text-muted">Chi phí nhập kho</div>
                <div class="fs-4 fw-bold text-warning">{{ number_format($totalImportCost, 0, ',', '.') }}đ</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="small text-muted">Chênh lệch (Thu - Nhập)</div>
                <div class="fs-4 fw-bold text-primary">{{ number_format($totalRevenue - $totalImportCost, 0, ',', '.') }}đ</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="small text-muted">Tồn kho / Sắp hết / Hết</div>
                <div class="fs-5 fw-bold">{{ $inventoryStats['total_stock'] }} <span class="small text-warning">({{ $inventoryStats['low_stock'] }})</span> <span class="small text-danger">({{ $inventoryStats['out_of_stock'] }})</span></div>
            </div></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Doanh thu theo ngày ({{ $ordersCount }} đơn)</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light"><tr><th>Ngày</th><th>Số đơn</th><th class="text-end">Doanh thu</th></tr></thead>
                        <tbody>
                            @forelse ($dailyRevenue as $r)
                                <tr>
                                    <td>{{ $r->day }}</td>
                                    <td>{{ $r->orders_count }}</td>
                                    <td class="text-end fw-bold text-success">{{ number_format((float) $r->revenue, 0, ',', '.') }}đ</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Không có dữ liệu trong khoảng này.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Báo cáo Nhập – Xuất – Tồn theo sách</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light"><tr><th>Sách</th><th>Đã nhập</th><th>Đã bán</th><th>Tồn hiện tại</th></tr></thead>
                        <tbody>
                            @foreach ($stockBooks as $b)
                                <tr>
                                    <td class="fw-semibold">{{ $b->title }}</td>
                                    <td>{{ (int) ($b->imported_qty ?? 0) }}</td>
                                    <td>{{ (int) ($b->sold_qty ?? 0) }}</td>
                                    <td>
                                        <span class="badge {{ $b->stock_quantity <= 0 ? 'text-bg-danger' : ($b->stock_quantity <= 5 ? 'text-bg-warning' : 'text-bg-success') }}">
                                            {{ $b->stock_quantity }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">{{ $stockBooks->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
@endsection
