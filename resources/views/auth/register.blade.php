@extends('layouts.app')

@section('title', 'Đăng Ký — Sóng Xanh Books')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="p-4 p-md-5 rounded-5 bg-white shadow-sm border" style="border-color: var(--ocean-200) !important;">
                    <div class="text-center mb-4">
                        <span class="section-pill mb-2"><i class="bi bi-water me-1"></i>Thành viên mới</span>
                        <h3 class="fw-bold mb-1" style="color: var(--ocean-900);">Đăng Ký Tài Khoản</h3>
                        <p class="text-muted small mb-0">Tạo tài khoản để đặt sách mới và theo dõi đơn hàng dễ dàng</p>
                    </div>

                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-3" required>
                            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3" required>
                            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control rounded-3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Địa chỉ</label>
                            <input type="text" name="address" value="{{ old('address') }}" class="form-control rounded-3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control rounded-3" required>
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                        </div>
                        <button type="submit" class="btn btn-ocean w-100 py-2">
                            <i class="bi bi-person-plus me-1"></i>Đăng ký ngay
                        </button>
                    </form>

                    <div class="text-center mt-4 small text-muted">
                        Đã có tài khoản? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--ocean-600);">Đăng nhập</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
