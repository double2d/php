@extends('layouts.app')

@section('title', 'Hồ Sơ Cá Nhân — Sóng Xanh Books')

@section('content')
    <div class="container py-4">
        <span class="section-pill mb-2"><i class="bi bi-person-gear me-1"></i>Tài khoản của bạn</span>
        <h2 class="fw-bold mb-4" style="color: var(--ocean-900);">Hồ Sơ Cá Nhân</h2>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                    <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Thông tin liên hệ</h5>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" value="{{ $user->email }}" class="form-control rounded-3 bg-light" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control rounded-3" required>
                            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control rounded-3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Địa chỉ mặc định</label>
                            <textarea name="address" rows="2" class="form-control rounded-3">{{ old('address', $user->address) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-ocean px-4 py-2">
                            <i class="bi bi-save me-1"></i>Lưu thông tin
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-4 rounded-4 bg-white shadow-sm border" style="border-color: var(--ocean-100) !important;">
                    <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Đổi mật khẩu</h5>
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" class="form-control rounded-3" required>
                            @error('current_password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mật khẩu mới</label>
                            <input type="password" name="password" class="form-control rounded-3" required>
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Xác nhận mật khẩu mới</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                        </div>
                        <button type="submit" class="btn btn-ocean-outline px-4 py-2">
                            <i class="bi bi-key me-1"></i>Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
