@extends('layouts.admin')

@section('title', 'Chi tiết người dùng — ' . $user->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Người dùng: {{ $user->name }}</h3>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Quay lại</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">Thông tin tài khoản</div>
                <div class="card-body small d-grid gap-2">
                    <div><strong>Email:</strong> {{ $user->email }}</div>
                    <div><strong>Điện thoại:</strong> {{ $user->phone ?? '—' }}</div>
                    <div><strong>Địa chỉ:</strong> {{ $user->address ?? '—' }}</div>
                    <div><strong>Trạng thái:</strong> {{ $user->is_active ? 'Hoạt động' : 'Đã khóa' }}</div>
                    <div><strong>Quyền:</strong> {{ $user->is_admin ? 'Quản trị viên' : 'Khách hàng' }}</div>
                </div>
            </div>

            <form action="{{ route('admin.users.resetPassword', $user) }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                @method('PATCH')
                <div class="card-header bg-white fw-bold">Đặt lại mật khẩu</div>
                <div class="card-body">
                    <div class="mb-2">
                        <input type="password" name="new_password" class="form-control form-control-sm" placeholder="Mật khẩu mới (tối thiểu 6 ký tự)" required>
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm w-100">Đặt lại mật khẩu</button>
                </div>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Lịch sử đơn hàng ({{ $orders->total() }})</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $ord)
                                <tr>
                                    <td class="fw-bold">{{ $ord->order_code }}</td>
                                    <td>{{ $ord->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="fw-bold">{{ number_format((float) $ord->total_amount, 0, ',', '.') }}đ</td>
                                    <td><span class="badge text-bg-secondary">{{ $ord->status }}</span></td>
                                    <td class="text-end"><a href="{{ route('admin.orders.show', $ord) }}" class="btn btn-sm btn-outline-primary">Xem</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Chưa có đơn hàng nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">{{ $orders->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
@endsection
