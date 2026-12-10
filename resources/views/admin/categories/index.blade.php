@extends('layouts.admin')

@section('title', 'Quản lý Danh mục — Admin')

@section('content')
    <h3 class="fw-bold mb-4"><i class="bi bi-folder2-open me-2 text-primary"></i>Quản lý Danh mục Sách</h3>

    <div class="row g-4">
        <div class="col-lg-4">
            <form action="{{ route('admin.categories.store') }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                <div class="card-header bg-white fw-bold">Thêm danh mục mới</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mô tả</label>
                        <textarea name="description" rows="2" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Thêm danh mục</button>
                </div>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Tên danh mục &amp; Mô tả</th>
                                <th>Slug</th>
                                <th>Số sách</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $cat)
                                <tr>
                                    <td>
                                        <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $cat->name }}" class="form-control form-control-sm" required>
                                            <input type="text" name="description" value="{{ $cat->description }}" class="form-control form-control-sm" placeholder="Mô tả">
                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Lưu"><i class="bi bi-check2"></i></button>
                                        </form>
                                    </td>
                                    <td><code>{{ $cat->slug }}</code></td>
                                    <td><span class="badge text-bg-info">{{ $cat->books_count }}</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
