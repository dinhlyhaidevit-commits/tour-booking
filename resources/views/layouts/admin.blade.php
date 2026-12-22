<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản Trị Hệ Thống - VN-Travel')</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Be Vietnam Pro', sans-serif; background-color: #f1f5f9; }
        .sidebar { width: 260px; min-height: 100vh; background: #0f172a; color: #cbd5e1; }
        .sidebar .nav-link { color: #94a3b8; border-radius: .6rem; padding: .65rem 1rem; margin-bottom: .25rem; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1e293b; color: #fff; }
        .sidebar .nav-link.active { border-left: 4px solid #38bdf8; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar Trái -->
    <aside class="sidebar p-3 d-flex flex-column">
        <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fs-5 fw-bold px-2 py-3 border-bottom border-secondary mb-3">
            <i class="bi bi-shield-lock-fill text-info me-1"></i> ADMIN TRAVEL
        </a>

        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard Thống kê
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.tours.*') ? 'active' : '' }}" href="{{ route('admin.tours.index') }}">
                    <i class="bi bi-map me-2"></i> Quản lý Tour
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                    <i class="bi bi-journal-check me-2"></i> Quản lý Đơn đặt Tour
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags me-2"></i> Danh mục Tour
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}" href="{{ route('admin.promotions.index') }}">
                    <i class="bi bi-percent me-2"></i> Mã Khuyến mãi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                    <i class="bi bi-people me-2"></i> Quản lý Khách hàng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
                    <i class="bi bi-star-half me-2"></i> Quản lý Đánh giá
                </a>
            </li>
        </ul>

        <div class="pt-3 border-top border-secondary">
            <a href="{{ route('home') }}" class="btn btn-outline-info btn-sm w-100 mb-2">
                <i class="bi bi-box-arrow-up-right me-1"></i> Xem trang Khách hàng
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm w-100">Đăng xuất</button>
            </form>
        </div>
    </aside>

    <!-- Nội dung Phải -->
    <div class="flex-grow-1 d-flex flex-column">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Bảng điều khiển')</h5>
            <span class="text-muted small"><i class="bi bi-person-badge me-1"></i> {{ auth()->user()->name }}</span>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>