@extends('layouts.admin')

@section('title', 'Tạo Phiếu Nhập Kho — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Tạo Phiếu Nhập Kho</h3>
        <a href="{{ route('admin.import-receipts.index') }}" class="btn btn-outline-secondary btn-sm">Quay lại</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">@foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.import-receipts.store') }}" method="POST" class="card border-0 shadow-sm">
        @csrf
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Nhà cung cấp <span class="text-danger">*</span></label>
                    <select name="supplier_id" class="form-select" required>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <label class="form-label small fw-semibold">Ghi chú phiếu nhập</label>
                    <input type="text" name="note" value="{{ old('note') }}" class="form-control" placeholder="Ví dụ: Nhập bổ sung đợt tháng 12...">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Danh sách sách nhập</h6>
                <button type="button" id="add-row-btn" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i>Thêm dòng sách
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle small" id="import-items-table">
                    <thead class="table-light">
                        <tr>
                            <th>Sách</th>
                            <th style="width: 140px;">Số lượng</th>
                            <th style="width: 180px;">Giá nhập (VNĐ)</th>
                            <th style="width: 60px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="items[0][book_id]" class="form-select form-select-sm" required>
                                    @foreach ($books as $b)
                                        <option value="{{ $b->id }}">{{ $b->title }} (Tồn: {{ $b->stock_quantity }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" name="items[0][quantity]" value="10" min="1" class="form-control form-control-sm" required></td>
                            <td><input type="number" name="items[0][import_price]" value="50000" min="0" class="form-control form-control-sm" required></td>
                            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-end">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>Lưu phiếu &amp; Cộng tồn kho</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        let idx = 1;
        const tbody = document.querySelector('#import-items-table tbody');
        const optionsHtml = @json($books->map(fn($b) => "<option value='{$b->id}'>" . e($b->title) . " (Tồn: {$b->stock_quantity})</option>")->implode(''));

        document.getElementById('add-row-btn')?.addEventListener('click', () => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><select name="items[${idx}][book_id]" class="form-select form-select-sm" required>${optionsHtml}</select></td>
                <td><input type="number" name="items[${idx}][quantity]" value="10" min="1" class="form-control form-control-sm" required></td>
                <td><input type="number" name="items[${idx}][import_price]" value="50000" min="0" class="form-control form-control-sm" required></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x"></i></button></td>
            `;
            tbody.appendChild(tr);
            idx++;
        });

        tbody?.addEventListener('click', (e) => {
            const btn = e.target.closest('.remove-row');
            if (btn && tbody.querySelectorAll('tr').length > 1) {
                btn.closest('tr').remove();
            }
        });
    })();
</script>
@endpush
