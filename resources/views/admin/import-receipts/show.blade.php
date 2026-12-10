@extends('layouts.admin')

@section('title', 'Phiếu Nhập Kho #PN-' . $importReceipt->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h3 class="fw-bold mb-0">Phiếu Nhập Kho #PN-{{ $importReceipt->id }}</h3>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-printer me-1"></i>In phiếu nhập
            </button>
            <a href="{{ route('admin.import-receipts.index') }}" class="btn btn-outline-primary btn-sm">Quay lại</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body small row g-3">
            <div class="col-md-4"><strong>Nhà cung cấp:</strong> {{ $importReceipt->supplier?->name }}</div>
            <div class="col-md-4"><strong>Người lập phiếu:</strong> {{ $importReceipt->user?->name ?? 'Admin' }}</div>
            <div class="col-md-4"><strong>Ngày nhập:</strong> {{ $importReceipt->created_at?->format('d/m/Y H:i') }}</div>
            <div class="col-12"><strong>Ghi chú:</strong> {{ $importReceipt->note ?: 'Không có' }}</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Sách</th>
                        <th>Số lượng nhập</th>
                        <th>Đơn giá nhập</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($importReceipt->details as $d)
                        <tr>
                            <td class="fw-semibold">{{ $d->book?->title ?? 'Sách đã xóa' }}</td>
                            <td>{{ $d->quantity }}</td>
                            <td>{{ number_format((float) $d->import_price, 0, ',', '.') }}đ</td>
                            <td class="text-end fw-bold">{{ number_format((float) ($d->quantity * $d->import_price), 0, ',', '.') }}đ</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Tổng tiền nhập:</td>
                        <td class="text-end fs-5 fw-bold text-success">{{ number_format((float) $importReceipt->total_amount, 0, ',', '.') }}đ</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
