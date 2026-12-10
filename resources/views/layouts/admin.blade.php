<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị Nhà sách')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-xl navbar-dark bg-dark shadow-sm mb-4 no-print">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-book-half me-2 text-info"></i>Bookstore Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto gap-1 small">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.books.*') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.books.index') }}">
                            <i class="bi bi-journal-bookmark me-1"></i>Sách
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.categories.*', 'admin.tags.*') ? 'active fw-semibold text-info' : '' }}" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-tags me-1"></i>Danh mục &amp; Tag
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">Quản lý Danh mục</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.tags.index') }}">Quản lý Tag</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.suppliers.*') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.suppliers.index') }}">
                            <i class="bi bi-building me-1"></i>Nhà cung cấp
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.import-receipts.*') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.import-receipts.index') }}">
                            <i class="bi bi-box-arrow-in-down me-1"></i>Nhập kho
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.orders.index') }}">
                            <i class="bi bi-receipt me-1"></i>Đơn hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people me-1"></i>Người dùng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.reviews.index') }}">
                            <i class="bi bi-star me-1"></i>Đánh giá
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active fw-semibold text-info' : '' }}" href="{{ route('admin.reports.index') }}">
                            <i class="bi bi-bar-chart-line me-1"></i>Báo cáo
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-light small gap-2">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-info">
                        <i class="bi bi-shop me-1"></i>Xem Web
                    </a>
                    <span class="d-none d-lg-inline">
                        <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">
                            <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm no-print" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
