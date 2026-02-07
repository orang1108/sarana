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

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #7c3aed, #a78bfa);
            color: white;
            padding: 25px;
            box-shadow: 4px 0 15px rgba(124, 58, 237, .3);
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar.collapsed {
            transform: translateX(-260px);
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .sidebar h4 {
            font-weight: 700;
            margin: 0;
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

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 0;
            transition: margin-left 0.3s ease;
        }

        .content.expanded {
            margin-left: 0;
        }

       /* ===============================
   TOP NAVBAR
   =============================== */

   /* ===============================
   FORCE TITLE NAVBAR PUTIH
   =============================== */

/* Judul halaman */
.top-navbar .page-title {
    color: #ffffff !important;
    font-weight: 700;
}

/* Icon di judul */
.top-navbar .page-title i {
    color: #ffffff !important;
}

/* Pastikan span / text apapun ikut putih */
.top-navbar .page-title * {
    color: #ffffff !important;
}

.top-navbar {
    background: linear-gradient(180deg, #7c3aed, #a78bfa);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 999;
    box-shadow: 0 4px 15px rgba(124, 58, 237, .35);
}


        .navbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .hamburger-btn {
            background: rgba(255,255,255,.15);
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 10px;
            transition: .2s;
        }

        .hamburger-btn:hover {
            background: rgba(255,255,255,.25);
}

         .page-title {
            font-weight: 700;
            color: white;
            margin: 0;
            font-size: 1.25rem;
            text-shadow: 0 2px 6px rgba(0,0,0,.25);
}

        /* PROFILE DROPDOWN */
        .profile-dropdown {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 50px;
            transition: 0.2s;
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
        }

        .profile-trigger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(124, 58, 237, .3);
        }

        .profile-avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid white;
            object-fit: cover;
            background: white;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-name {
            font-weight: 600;
            color: white;
            font-size: 0.95rem;
            line-height: 1.2;
        }

        .profile-role {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .dropdown-arrow {
            color: white;
            font-size: 0.9rem;
        }

        /* DROPDOWN MENU */
        .dropdown-menu-custom {
            position: absolute;
            top: 60px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(124, 58, 237, .2);
            min-width: 200px;
            display: none;
            overflow: hidden;
        }

        .dropdown-menu-custom.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-menu-custom a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
            transition: 0.2s;
        }

        .dropdown-menu-custom a:hover {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .dropdown-menu-custom a i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* MAIN CONTENT AREA */
        .main-content {
            padding: 30px;
        }


        @yield('extra-css')
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h4><i class="bi bi-shield-check me-2"></i>Admin Panel</h4>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>
    <a href="{{ route('admin.aspirasi.index') }}" class="{{ request()->routeIs('admin.aspirasi.*') && !request()->routeIs('admin.aspirasi.histori') ? 'active' : '' }}">
        <i class="bi bi-chat-dots me-2"></i> Aspirasi Masuk
    </a>
    <a href="{{ route('admin.aspirasi.histori') }}" class="{{ request()->routeIs('admin.aspirasi.histori') ? 'active' : '' }}">
        <i class="bi bi-clock-history me-2"></i> Histori Aspirasi
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
        <i class="bi bi-tags me-2"></i> Kategori
    </a>

    <hr style="border-color: rgba(255,255,255,.3); margin: 2rem 0;">

    <a href="/logout">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>
</div>

{{-- CONTENT --}}
<div class="content" id="content">
    {{-- TOP NAVBAR --}}
   <div class="top-navbar">
        <div class="navbar-left">
            <button class="hamburger-btn" onclick="toggleSidebar()">
                <i class="bi bi-list" id="hamburger-icon"></i>
            </button>
            <h5 class="page-title">
                @if(request()->routeIs('admin.dashboard'))
                    <i class="bi bi-house-door me-2"></i>Dashboard
                @elseif(request()->routeIs('admin.aspirasi.index'))
                    <i class="bi bi-pencil-square me-2"></i>Aspirasi
                @elseif(request()->routeIs('admin.aspirasi.histori'))
                    <i class="bi bi-clock-histori me-2"></i>Histori Aspirasi
                @elseif(request()->routeIs('admin.kategori.index'))
                    <i class="bi bi-tags me-2"></i> Kategori
                @elseif(request()->routeIs('admin.profil'))
                    <i class="bi bi-person-circle me-2"></i>Profil Saya

                    @endif
            </h5>
        </div>

        {{-- PROFILE DROPDOWN --}}
        <div class="profile-dropdown">
            <div class="profile-trigger" onclick="toggleProfileDropdown()">
                @php
                    $fotoUrl = auth()->user()->foto
                        ? asset('storage/' . auth()->user()->foto)
                        : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&size=100&background=7c3aed&color=fff';
                @endphp

                <img src="{{ $fotoUrl }}" alt="Profile" class="profile-avatar-small">

                <div class="profile-info">
                    <span class="profile-name">{{ auth()->user()->name }}</span>
                    <span class="profile-role">Admin</span>
                </div>

                <i class="bi bi-chevron-down dropdown-arrow"></i>
            </div>

            <div class="dropdown-menu-custom" id="profile-dropdown">
                <a href="{{ route('admin.profil') }}">
                    <i class="bi bi-person-circle"></i> Profil Saya
                </a>
                <a href="/logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>

    

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle Sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const icon = document.getElementById('hamburger-icon');

    sidebar.classList.toggle('collapsed');
    content.classList.toggle('expanded');

    if (sidebar.classList.contains('collapsed')) {
        icon.classList.remove('bi-list');
        icon.classList.add('bi-x-lg');
    } else {
        icon.classList.remove('bi-x-lg');
        icon.classList.add('bi-list');
    }
}

// Toggle Profile Dropdown
function toggleProfileDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    dropdown.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('profile-dropdown');
    const trigger = document.querySelector('.profile-trigger');

    if (!trigger.contains(event.target) && !dropdown.contains(event.target)) {
        dropdown.classList.remove('show');
    }
});
</script>
@yield('extra-js')
</body>
</html>
