<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e9d5ff, #c4b5fd, #a78bfa);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #7c3aed, #a78bfa);
            color: white;
            padding: 25px;
            box-shadow: 4px 0 15px rgba(124, 58, 237, .3);
            z-index: 1000;
        }

        .sidebar h4 {
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, .25);
            transform: translateX(5px);
        }

        .content {
            margin-left: 260px;
            padding: 30px;
        }

        @yield('extra-css')
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <h4><i class="bi bi-shield-check me-2"></i>Admin Panel</h4>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="{{ route('admin.aspirasi.index') }}"
            class="menu-item {{ request()->is('admin/aspirasi') ? 'active' : '' }}">
               <i class="bi bi-chat-dots me-2"></i> Aspirasi Masuk
           
        </a>

        <a href="{{ route('admin.aspirasi.histori') }}"
            class="{{ request()->routeIs('admin.aspirasi.histori') ? 'active' : '' }}">
            <i class="bi bi-clock-history me-2"></i> Histori Aspirasi
        </a>
        <a href="{{ route('admin.kategori.index') }}"
            class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags me-2"></i> Kategori
        </a>

        <hr style="border-color: rgba(255,255,255,.3); margin: 2rem 0;">

        <a href="/logout">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>

    {{-- CONTENT --}}
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('extra-js')
</body>

</html>
