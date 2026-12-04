@extends('layouts.app')

@section('title', 'Đăng Nhập — Sóng Xanh Books')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="p-4 p-md-5 rounded-5 bg-white shadow-sm border" style="border-color: var(--ocean-200) !important;">
                    <div class="text-center mb-4">
                        <span class="section-pill mb-2"><i class="bi bi-water me-1"></i>Sóng Xanh Books</span>
                        <h3 class="fw-bold mb-1" style="color: var(--ocean-900);">Đăng Nhập</h3>
                        <p class="text-muted small mb-0">Chào mừng bạn quay trở lại nhà sách</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small rounded-3">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email</label>
                            <input type="email" name="email" class="form-control rounded-3" value="{{ old('email', 'user@bookstore.vn') }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Mật khẩu</label>
                            <input type="password" name="password" class="form-control rounded-3" value="password123" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-ocean py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        Chưa có tài khoản? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--ocean-600);">Đăng ký ngay</a>
                    </div>

                    <div class="mt-4 pt-3 border-top small text-muted text-center">
                        <div class="mb-1"><strong>Khách hàng mẫu:</strong> <code>user@bookstore.vn</code> / <code>password123</code></div>
                        <div><strong>Admin mẫu:</strong> <code>admin@bookstore.vn</code> / <code>password123</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
