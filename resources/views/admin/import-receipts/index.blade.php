@extends('layouts.admin')

@section('title', 'Quản lý Phiếu Nhập Kho — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="bi bi-box-arrow-in-down me-2 text-primary"></i>Phiếu Nhập Kho</h3>
        <a href="{{ route('admin.import-receipts.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tạo phiếu nhập mới
        </a>
    </div>

    <form action="{{ route('admin.import-receipts.index') }}" method="GET" class="card border-0 shadow-sm mb-4">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Nhà cung cấp</label>
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">-- Tất cả NCC --</option>
                    @foreach ($suppliers as $sup)
                        <option value="{{ $sup->id }}" @selected((string) request('supplier_id') === (string) $sup->id)>{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Từ ngày</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Đến ngày</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Lọc</button>
                <a href="{{ route('admin.import-receipts.index') }}" class="btn btn-outline-secondary btn-sm">Xóa</a>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Mã phiếu</th>
                        <th>Nhà cung cấp</th>
                        <th>Người nhập</th>
                        <th>Số đầu sách</th>
                        <th>Tổng tiền nhập</th>
                        <th>Ngày nhập</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($receipts as $r)
                        <tr>
                            <td class="fw-bold text-primary">#PN-{{ $r->id }}</td>
                            <td class="fw-semibold">{{ $r->supplier?->name }}</td>
                            <td>{{ $r->user?->name ?? 'Admin' }}</td>
                            <td>{{ $r->details_count }}</td>
                            <td class="fw-bold text-success">{{ number_format((float) $r->total_amount, 0, ',', '.') }}đ</td>
                            <td class="text-muted">{{ $r->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.import-receipts.show', $r) }}" class="btn btn-sm btn-outline-primary">Chi tiết / In</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Chưa có phiếu nhập kho nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $receipts->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
