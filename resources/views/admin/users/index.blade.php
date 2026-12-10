@extends('layouts.admin')

@section('title', 'Quản lý Người dùng — Admin')

@section('content')
    <h3 class="fw-bold mb-3"><i class="bi bi-people me-2 text-primary"></i>Quản lý Người dùng</h3>

    <form action="{{ route('admin.users.index') }}" method="GET" class="card border-0 shadow-sm mb-4">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Tìm kiếm</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Tên, email, số điện thoại...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Vai trò</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="customer" @selected(request('role') === 'customer')>Khách hàng</option>
                    <option value="admin" @selected(request('role') === 'admin')>Quản trị viên</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Tìm</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Xóa</a>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Họ tên &amp; Email</th>
                        <th>SĐT</th>
                        <th>Số đơn</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $user->name }}</div>
                                <div class="text-muted">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->phone ?? '—' }}</td>
                            <td><span class="badge text-bg-light border text-dark">{{ $user->orders_count }} đơn</span></td>
                            <td>
                                <form action="{{ route('admin.users.toggleAdmin', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge border-0 {{ $user->is_admin ? 'text-bg-primary' : 'text-bg-secondary' }}" @disabled($user->id === auth()->id())>
                                        {{ $user->is_admin ? 'Admin' : 'Khách hàng' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.users.toggleActive', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge border-0 {{ $user->is_active ? 'text-bg-success' : 'text-bg-danger' }}" @disabled($user->id === auth()->id())>
                                        {{ $user->is_active ? 'Hoạt động' : 'Đã khóa' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">Chi tiết / Đơn</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
