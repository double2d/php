@extends('layouts.admin')

@section('title', 'Quản lý Sách — Admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="fw-bold mb-0"><i class="bi bi-journal-bookmark me-2 text-primary"></i>Quản lý Sách</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.books.exportCsv') }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Xuất CSV
            </a>
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Thêm sách mới
            </a>
        </div>
    </div>

    <form action="{{ route('admin.books.index') }}" method="GET" class="card border-0 shadow-sm mb-4">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tìm kiếm</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Tên sách, tác giả, ISBN...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Danh mục</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Trạng thái</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="active" @selected(request('status') === 'active')>Đang bán</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Đang ẩn</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Lọc</button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary btn-sm">Xóa</a>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Sách</th>
                        <th>Danh mục / NXB</th>
                        <th style="width: 220px;">Sửa nhanh Giá &amp; Kho</th>
                        <th>Hiển thị</th>
                        <th>Nổi bật</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>#{{ $book->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($book->cover_image)
                                        <img src="{{ $book->cover_image }}" alt="" style="width:38px;height:52px;object-fit:cover;" class="rounded border">
                                    @endif
                                    <div>
                                        <div class="fw-bold">{{ $book->title }}</div>
                                        <div class="text-muted">{{ $book->author }} • ISBN: {{ $book->isbn ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $book->category?->name }}</div>
                                <div class="text-muted">{{ $book->supplier?->name }}</div>
                            </td>
                            <td>
                                <form action="{{ route('admin.books.quickUpdate', $book) }}" method="POST" class="d-flex gap-1 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="price" value="{{ (int) $book->price }}" min="0" class="form-control form-control-sm" style="width: 95px;" title="Giá gốc">
                                    <input type="number" name="stock_quantity" value="{{ $book->stock_quantity }}" min="0" class="form-control form-control-sm" style="width: 65px;" title="Tồn kho">
                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Lưu nhanh"><i class="bi bi-check2"></i></button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.books.toggleActive', $book) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge border-0 {{ $book->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $book->is_active ? 'Đang bán' : 'Đang ẩn' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.books.toggleFeatured', $book) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge border-0 {{ $book->is_featured ? 'text-bg-warning' : 'text-bg-light text-dark border' }}">
                                        {{ $book->is_featured ? 'Nổi bật' : 'Thường' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Xóa sách này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Không có sách nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
