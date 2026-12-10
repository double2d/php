@extends('layouts.admin')

@section('title', 'Quản lý Tag — Admin')

@section('content')
    <h3 class="fw-bold mb-4"><i class="bi bi-tags me-2 text-primary"></i>Quản lý Tag Sách</h3>

    <div class="row g-4">
        <div class="col-lg-4">
            <form action="{{ route('admin.tags.store') }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                <div class="card-header bg-white fw-bold">Thêm Tag mới</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tên Tag <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Thêm Tag</button>
                </div>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Tên Tag</th>
                                <th>Slug</th>
                                <th>Số sách</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tags as $tag)
                                <tr>
                                    <td>
                                        <form action="{{ route('admin.tags.update', $tag) }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $tag->name }}" class="form-control form-control-sm" required>
                                            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-check2"></i></button>
                                        </form>
                                    </td>
                                    <td><code>{{ $tag->slug }}</code></td>
                                    <td><span class="badge text-bg-info">{{ $tag->books_count }}</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('Xóa tag này?')">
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
