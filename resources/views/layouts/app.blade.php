<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sóng Xanh Books — Nhà Sách Mới Trực Tuyến')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Dancing+Script:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ocean-50: #f0f9ff;
            --ocean-100: #e0f2fe;
            --ocean-200: #bae6fd;
            --ocean-300: #7dd3fc;
            --ocean-400: #38bdf8;
            --ocean-500: #0ea5e9;
            --ocean-600: #0284c7;
            --ocean-700: #0369a1;
            --ocean-900: #0c4a6e;
            --ink: #0f172a;
            --muted: #475569;
        }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            color: var(--ink);
            background-color: #eef7ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='140' height='32' viewBox='0 0 140 32'%3E%3Cpath d='M0 16 Q 35 4, 70 16 T 140 16' fill='none' stroke='%237dd3fc' stroke-width='1.35' stroke-opacity='0.62'/%3E%3Cpath d='M0 24 Q 35 14, 70 24 T 140 24' fill='none' stroke='%2338bdf8' stroke-width='0.9' stroke-opacity='0.3'/%3E%3C/svg%3E");
            background-size: 140px 32px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 84px;
        }

        .font-editorial {
            font-family: 'Playfair Display', serif;
        }

        .font-script {
            font-family: 'Dancing Script', cursive;
        }

        .floating-nav-wrap {
            position: fixed;
            top: 12px;
            left: 0;
            right: 0;
            z-index: 1040;
            padding: 0 12px;
            pointer-events: none;
        }

        .navbar-ocean {
            pointer-events: auto;
            max-width: 1320px;
            margin: 0 auto;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.76);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1.5px solid rgba(56, 189, 248, 0.45);
            box-shadow: 0 10px 30px rgba(2, 132, 199, 0.16);
        }

        .floating-dock {
            position: fixed;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1035;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 10px 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1.5px solid rgba(56, 189, 248, 0.45);
            box-shadow: 0 10px 28px rgba(2, 132, 199, 0.18);
        }

        .floating-dock-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--ocean-700);
            background: rgba(186, 230, 253, 0.55);
            border: 1px solid rgba(56, 189, 248, 0.45);
            text-decoration: none;
            position: relative;
            transition: all .2s ease;
        }

        .floating-dock-btn:hover {
            background: var(--ocean-600);
            color: #fff;
            transform: scale(1.08);
        }

        .btn-ocean {
            background: linear-gradient(135deg, var(--ocean-500), var(--ocean-700));
            color: #fff;
            border: none;
            border-radius: 999px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .btn-ocean:hover {
            background: linear-gradient(135deg, var(--ocean-600), var(--ocean-900));
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.32);
        }

        .btn-ocean-outline {
            background: rgba(255, 255, 255, 0.9);
            color: var(--ocean-700);
            border: 1.5px solid var(--ocean-400);
            border-radius: 999px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .btn-ocean-outline:hover {
            background: var(--ocean-100);
            color: var(--ocean-900);
            border-color: var(--ocean-600);
        }

        .hero-ocean {
            background: linear-gradient(160deg, rgba(186, 230, 253, 0.65) 0%, rgba(224, 242, 254, 0.72) 52%, rgba(255, 255, 255, 0.45) 100%);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            position: relative;
            overflow: hidden;
        }

        .glass-ocean {
            background: rgba(255, 255, 255, 0.62);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1.5px solid rgba(56, 189, 248, 0.42);
            box-shadow: 0 10px 30px rgba(2, 132, 199, 0.11);
        }

        .glass-ocean-soft {
            background: linear-gradient(135deg, rgba(186, 230, 253, 0.52) 0%, rgba(255, 255, 255, 0.58) 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1.5px solid rgba(56, 189, 248, 0.48);
            box-shadow: 0 12px 32px rgba(2, 132, 199, 0.12);
        }

        .wave-divider {
            display: block;
            width: 100%;
            height: 54px;
            line-height: 0;
        }

        .book-card {
            border: 1.5px solid rgba(125, 211, 252, 0.65);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease, background .22s ease;
            overflow: hidden;
        }

        .book-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 14px 30px rgba(2, 132, 199, 0.2);
            border-color: var(--ocean-500);
        }

        .book-cover-box {
            aspect-ratio: 3 / 4;
            background: linear-gradient(145deg, var(--ocean-100), var(--ocean-50));
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .book-cover-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .section-pill {
            display: inline-block;
            background: rgba(14, 165, 233, 0.14);
            color: var(--ocean-700);
            border: 1px solid rgba(56, 189, 248, 0.55);
            border-radius: 999px;
            padding: 4px 14px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .category-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid var(--ocean-200);
            color: var(--ocean-900);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all .2s ease;
        }

        .category-chip:hover,
        .category-chip.active {
            background: var(--ocean-600);
            color: #fff;
            border-color: var(--ocean-600);
        }

        .footer-ocean {
            margin-top: auto;
            background: linear-gradient(180deg, #0369a1 0%, #0c4a6e 100%);
            color: #e0f2fe;
        }

        .footer-ocean a {
            color: #bae6fd;
            text-decoration: none;
        }

        .footer-ocean a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .search-pill {
            border-radius: 999px;
            border: 1.5px solid var(--ocean-200);
            background: var(--ocean-50);
            padding-left: 16px;
        }

        .search-pill:focus-within {
            border-color: var(--ocean-500);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
        }

        /* ===== Phong cách phẳng giống mẫu: tiêu đề chữ kiểu lớn + đường kẻ phân cách + thẻ sách nhẹ ===== */
        .section-divider {
            height: 2px;
            border: 0;
            background: linear-gradient(90deg, rgba(2, 132, 199, 0.75) 0%, rgba(56, 189, 248, 0.5) 60%, rgba(186, 230, 253, 0.15) 100%);
            margin: 18px 0 42px;
        }

        .home-section {
            padding: 3.2rem 0;
        }

        .home-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
        }

        .home-title {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: clamp(2.7rem, 5vw, 4rem);
            line-height: 1.05;
            letter-spacing: -0.5px;
            color: var(--ink);
            margin: 0;
        }

        .home-title span {
            color: var(--ocean-600);
            font-style: italic;
        }

        .home-more {
            font-weight: 700;
            font-size: .85rem;
            color: var(--ink);
            text-decoration: none;
            padding-bottom: 6px;
            border-bottom: 2px solid var(--ocean-500);
            white-space: nowrap;
        }

        .home-more:hover {
            color: var(--ocean-600);
        }

        .book-tile {
            background: rgba(186, 230, 253, 0.38);
            border-radius: 18px;
            padding: 12px 10px 12px;
            transition: transform .2s ease, background .2s ease;
        }

        .book-tile:hover {
            transform: translateY(-4px);
            background: rgba(186, 230, 253, 0.65);
        }

        .book-tile-cover {
            position: relative;
            display: block;
            aspect-ratio: 3 / 4;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 10px;
            box-shadow: 0 6px 14px rgba(3, 105, 161, .18);
        }

        .book-tile-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hot-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            background: linear-gradient(135deg, #f97316, #dc2626);
            color: #fff;
            font-weight: 800;
            font-size: .72rem;
            padding: 3px 9px;
            border-radius: 999px;
            box-shadow: 0 3px 8px rgba(220, 38, 38, .4);
        }

        .sale-badge {
            position: absolute;
            top: 6px;
            left: 6px;
            background: #0369a1;
            color: #fff;
            font-weight: 700;
            font-size: .7rem;
            padding: 3px 8px;
            border-radius: 999px;
        }

        .book-tile-title {
            display: block;
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.35;
            color: var(--ocean-900);
            text-decoration: none;
            margin-bottom: 4px;
            min-height: 2.5em;
        }

        .book-tile-title:hover {
            color: var(--ocean-900);
        }

        .tile-order-btn {
            background: var(--ocean-700);
            color: #fff;
            border: 0;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            padding: 5px 11px;
        }

        .tile-order-btn:hover {
            background: var(--ocean-900);
        }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.8rem, 4.8vw, 4rem);
            font-weight: 800;
            line-height: 1;
            color: var(--ocean-600);
        }

        .stat-label {
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .5px;
            color: var(--ink);
            margin-top: 6px;
        }

        .review-note {
            background: #fff;
            padding: 20px;
            border-radius: 4px 18px 18px 18px;
            box-shadow: 4px 5px 0 rgba(56, 189, 248, .35);
            border: 1px solid rgba(125, 211, 252, .6);
        }

        /* Khung ảnh Hero phá cách (hình giọt nước / sóng biển hữu cơ) */
        .hero-organic-wrap {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }

        .hero-organic-ring {
            position: absolute;
            inset: -12px;
            border-radius: 58% 42% 38% 62% / 46% 56% 44% 54%;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.38), rgba(2, 132, 199, 0.22));
            border: 2px dashed rgba(2, 132, 199, 0.45);
            animation: waveMorph 9s ease-in-out infinite reverse;
            z-index: 0;
        }

        .hero-organic-frame {
            position: relative;
            z-index: 1;
            width: 100%;
            aspect-ratio: 5 / 4.4;
            border-radius: 62% 38% 52% 48% / 44% 58% 42% 56%;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 22px 48px rgba(2, 132, 199, 0.24);
            animation: waveMorph 10s ease-in-out infinite;
            background: #e0f2fe;
        }

        .hero-organic-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @keyframes waveMorph {
            0%, 100% {
                border-radius: 62% 38% 52% 48% / 44% 58% 42% 56%;
            }
            50% {
                border-radius: 44% 56% 38% 62% / 58% 42% 56% 44%;
            }
        }

        /* Khung ảnh phá cách cho mục Giới thiệu (dạng lá sóng nghiêng, không vuông) */
        .about-art-wrap {
            position: relative;
            max-width: 470px;
            margin: 0 auto;
        }

        .about-art-back {
            position: absolute;
            inset: 8px -10px -10px 14px;
            border-radius: 32% 68% 58% 42% / 54% 34% 66% 46%;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.45), rgba(2, 132, 199, 0.25));
            transform: rotate(4deg);
            z-index: 0;
        }

        .about-art-frame {
            position: relative;
            z-index: 1;
            width: 100%;
            aspect-ratio: 16 / 11;
            border-radius: 34% 66% 60% 40% / 58% 35% 65% 42%;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 20px 42px rgba(2, 132, 199, 0.22);
            transform: rotate(-2deg);
            transition: transform .35s ease;
            background: #e0f2fe;
        }

        .about-art-wrap:hover .about-art-frame {
            transform: rotate(0deg) scale(1.02);
        }

        .about-art-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Cụm nút liên hệ tư vấn cố định góc dưới phải (Facebook + Hotline) */
        .floating-contact {
            position: fixed;
            right: 18px;
            bottom: 22px;
            z-index: 1036;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .contact-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 8px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.86rem;
            color: var(--ocean-900);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1.5px solid rgba(56, 189, 248, 0.55);
            box-shadow: 0 8px 24px rgba(2, 132, 199, 0.22);
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .contact-pill-btn:hover {
            transform: translateY(-2px);
            background: #ffffff;
            color: var(--ocean-700);
            box-shadow: 0 12px 28px rgba(2, 132, 199, 0.3);
        }

        .contact-icon-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .contact-fb-circle {
            background: linear-gradient(135deg, #1877f2, #0d5bd9);
        }

        .contact-phone-circle {
            background: linear-gradient(135deg, #0ea5e9, #0369a1);
            animation: phonePulse 2.2s infinite;
        }

        @keyframes phonePulse {
            0% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.55); }
            70% { box-shadow: 0 0 0 10px rgba(14, 165, 233, 0); }
            100% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0); }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $navCategories = \App\Models\Category::orderBy('name')->get();
        $cartCount = \App\Http\Controllers\CartController::getCartCount();
    @endphp

    <div class="floating-nav-wrap">
        <nav class="navbar navbar-expand-lg navbar-ocean py-2 px-3">
            <div class="container-fluid px-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-decoration-none" href="{{ route('home') }}" style="color: var(--ocean-900);">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:38px;height:38px;background:linear-gradient(135deg,#38bdf8,#0284c7);color:#fff;">
                    <i class="bi bi-book-half"></i>
                </span>
                <span>Sóng Xanh <span class="fw-normal" style="color:var(--ocean-600);">Books</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse gap-3" id="mainNavbar">
                <form action="{{ route('books.index') }}" method="GET" class="d-flex mx-lg-auto my-2 my-lg-0 flex-grow-1 position-relative" style="max-width: 420px;">
                    <div class="input-group search-pill">
                        <input type="text" id="nav-search-input" name="q" value="{{ request('q') }}" autocomplete="off" class="form-control border-0 bg-transparent shadow-none" placeholder="Tìm tên sách, tác giả, ISBN...">
                        <button class="btn border-0 text-primary pe-3" type="submit" title="Tìm kiếm">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div id="nav-search-suggest" class="list-group position-absolute top-100 start-0 end-0 mt-2 shadow rounded-4 overflow-hidden d-none" style="z-index: 1050;"></div>
                </form>

                <ul class="navbar-nav align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('home') ? 'text-primary' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('books.index') && request('sort') !== 'newest' ? 'text-primary' : '' }}" href="{{ route('books.index') }}">Kho sách</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('books.index') && request('sort') === 'newest' ? 'text-primary' : '' }}" href="{{ route('books.index', ['sort' => 'newest']) }}">Sách mới</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">Thể loại</a>
                        <ul class="dropdown-menu border-0 shadow-sm rounded-4 p-2">
                            @foreach ($navCategories as $cat)
                                <li>
                                    <a class="dropdown-item rounded-3" href="{{ route('books.index', ['category' => $cat->slug]) }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li class="nav-item ms-lg-1">
                        <a href="{{ route('cart.index') }}" class="btn btn-ocean-outline btn-sm position-relative px-3 py-2">
                            <i class="bi bi-bag-heart me-1"></i>Giỏ hàng
                            @if ($cartCount > 0)
                                <span class="badge rounded-pill bg-primary ms-1">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>

                    @auth
                        <li class="nav-item dropdown ms-lg-1">
                            <a class="btn btn-ocean btn-sm dropdown-toggle px-3 py-2" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 16) }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 p-2">
                                <li><a class="dropdown-item rounded-3" href="{{ route('orders.index') }}"><i class="bi bi-receipt me-2 text-primary"></i>Đơn hàng của tôi</a></li>
                                <li><a class="dropdown-item rounded-3" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2 text-primary"></i>Hồ sơ cá nhân</a></li>
                                @if (auth()->user()->is_admin)
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item rounded-3 fw-semibold text-primary" href="{{ route('admin.suppliers.index') }}"><i class="bi bi-shield-lock me-2"></i>Trang Quản trị</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3 text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-lg-1">
                            <a href="{{ route('login') }}" class="btn btn-ocean btn-sm px-3 py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    </div>

    {{-- Khung chức năng cố định bên phải khi cuộn trang --}}
    <div class="floating-dock d-none d-md-flex" aria-label="Thanh truy cập nhanh">
        <a href="{{ route('home') }}" class="floating-dock-btn" title="Trang chủ">
            <i class="bi bi-house-door-fill"></i>
        </a>
        <a href="{{ route('books.index') }}" class="floating-dock-btn" title="Tủ sách mới">
            <i class="bi bi-book-half"></i>
        </a>
        <a href="{{ route('cart.index') }}" class="floating-dock-btn" title="Giỏ hàng">
            <i class="bi bi-bag-heart-fill"></i>
            @if ($cartCount > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size: 0.65rem;">
                    {{ $cartCount }}
                </span>
            @endif
        </a>
        @auth
            <a href="{{ route('orders.index') }}" class="floating-dock-btn" title="Đơn hàng của tôi">
                <i class="bi bi-receipt"></i>
            </a>
        @else
            <a href="{{ route('login') }}" class="floating-dock-btn" title="Đăng nhập">
                <i class="bi bi-person-fill"></i>
            </a>
        @endauth
        <button type="button" class="floating-dock-btn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Lên đầu trang">
            <i class="bi bi-arrow-up"></i>
        </button>
    </div>

    {{-- Cụm nút liên hệ tư vấn cố định góc dưới bên phải --}}
    <div class="floating-contact" aria-label="Liên hệ tư vấn">
        <a href="https://www.facebook.com/chinkhaaa" target="_blank" rel="noopener noreferrer" class="contact-pill-btn" title="Nhắn tin Facebook tư vấn">
            <span class="contact-icon-circle contact-fb-circle">
                <i class="bi bi-facebook"></i>
            </span>
            <span class="d-none d-sm-inline">Tư vấn Facebook</span>
        </a>
        <a href="tel:0888213445" class="contact-pill-btn" title="Gọi tư vấn: 0888213445">
            <span class="contact-icon-circle contact-phone-circle">
                <i class="bi bi-telephone-fill"></i>
            </span>
            <span>0888.213.445</span>
        </a>
    </div>

    @if (session('success') || session('error'))
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-info border-0 shadow-sm rounded-4 alert-dismissible fade show" style="background:#e0f2fe;color:#0369a1;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Wave transition to footer --}}
    <div class="mt-5" style="line-height:0;">
        <svg class="wave-divider" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="#bae6fd" fill-opacity="0.45" d="M0,32 C240,68 480,0 720,32 C960,64 1200,10 1440,38 L1440,70 L0,70 Z"></path>
            <path fill="#0369a1" d="M0,45 C320,12 620,72 960,36 C1180,14 1340,42 1440,48 L1440,70 L0,70 Z"></path>
        </svg>
    </div>
    <footer class="footer-ocean py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h4 class="font-editorial fw-bold text-white mb-2">
                        <i class="bi bi-book-half me-2"></i>Sóng Xanh Books
                    </h4>
                    <p class="mb-3 opacity-75">
                        Nhà sách trực tuyến chuyên cung cấp <strong>100% sách mới chính hãng</strong> từ các nhà xuất bản uy tín, mang tri thức đến bạn nhẹ nhàng như làn sóng biển.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('books.index') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-primary">
                            Khám phá tủ sách
                        </a>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                            Xem giỏ hàng
                        </a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-bold text-white mb-3">Danh mục sách</h6>
                    <ul class="list-unstyled d-grid gap-2 small">
                        @foreach ($navCategories->take(5) as $cat)
                            <li><a href="{{ route('books.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="fw-bold text-white mb-3">Tài khoản &amp; Hỗ trợ</h6>
                    <ul class="list-unstyled d-grid gap-2 small">
                        <li><a href="{{ route('books.index', ['sale' => 1]) }}">Sách đang giảm giá</a></li>
                        <li><a href="{{ route('cart.index') }}">Giỏ hàng của bạn</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}">Theo dõi đơn hàng</a></li>
                            <li><a href="{{ route('profile.edit') }}">Cập nhật hồ sơ cá nhân</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Đăng nhập</a></li>
                            <li><a href="{{ route('register') }}">Đăng ký thành viên</a></li>
                        @endauth
                        <li><a href="tel:0888213445"><i class="bi bi-telephone-fill me-1"></i>Hotline tư vấn: 0888 213 445</a></li>
                        <li><a href="https://www.facebook.com/chinkhaaa" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook me-1"></i>Facebook: facebook.com/chinkhaaa</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-light border-opacity-25 my-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center small opacity-75">
                <span>&copy; {{ date('Y') }} Sóng Xanh Books — Đồ án Website Bán Sách Laravel.</span>
                <span>100% Sách Mới Chính Hãng</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const input = document.getElementById('nav-search-input');
            const box = document.getElementById('nav-search-suggest');
            if (!input || !box) return;

            let timer = null;
            input.addEventListener('input', function () {
                const q = this.value.trim();
                clearTimeout(timer);
                if (q.length < 2) {
                    box.classList.add('d-none');
                    box.innerHTML = '';
                    return;
                }
                timer = setTimeout(async function () {
                    try {
                        const res = await fetch('{{ route('books.suggest') }}?q=' + encodeURIComponent(q));
                        const items = await res.json();
                        if (!items.length) {
                            box.classList.add('d-none');
                            box.innerHTML = '';
                            return;
                        }
                        box.innerHTML = items.map(item => `
                            <a href="${item.url}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2 py-2">
                                <div class="text-truncate">
                                    <div class="fw-semibold small text-dark text-truncate">${item.title}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">${item.author}</div>
                                </div>
                                <span class="badge rounded-pill" style="background:#e0f2fe;color:#0369a1;">${item.price}</span>
                            </a>
                        `).join('');
                        box.classList.remove('d-none');
                    } catch (e) {
                        box.classList.add('d-none');
                    }
                }, 220);
            });

            document.addEventListener('click', function (e) {
                if (!input.contains(e.target) && !box.contains(e.target)) {
                    box.classList.add('d-none');
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
