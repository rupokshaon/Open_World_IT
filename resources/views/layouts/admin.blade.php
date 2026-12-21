<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Admin Dashboard - Future Digital IT')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;   /* Desktop view e fixed */
            top: 0;
            left: 0;
            background: #193370;
            padding-top: 60px;
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        /* Mobile hidden sidebar */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%); /* hidden by default */
            }
            .sidebar.active {
                transform: translateX(0); /* show when active */
            }
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 4px;
            transition: 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
        }

        /* Content */
        .content {
            margin-left: 250px; /* desktop spacing */
            padding: 20px;
            transition: margin-left 0.3s ease;
        }
        @media (max-width: 768px) {
            .content {
                margin-left: 0; /* mobile no space */
            }
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        .topbar h5 {
            margin: 0;
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        .sidebar-overlay.active {
            display: block;
        }
    </style>
    @stack('head')
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Admin Panel</h4>
        <a href="{{ url('/admin/dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="{{ route('admin.contacts.index') }}" class="{{ Request::is('admin/contacts*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i> Contact Messages
        </a>
        
        <a href="{{ route('admin.appointments.index') }}" class="{{ Request::is('admin/appointments*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check"></i> Appointments
        </a>

        <a href="{{ url('/admin/blogs') }}" class="{{ Request::is('admin/blogs*') ? 'active' : '' }}">
            <i class="fas fa-blog"></i> Blogs
        </a>
        <a href="{{ url('/admin/services') }}" class="{{ Request::is('admin/services*') ? 'active' : '' }}">
            <i class="fas fa-cogs"></i> Services
        </a>
        <a href="{{ url('/admin/settings') }}" class="{{ Request::is('admin/settings*') ? 'active' : '' }}">
            <i class="fas fa-gear"></i> Settings
        </a>
        <a href="{{ route('admin.logout') }}">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- Overlay -->
    <div class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="content">
        <!-- Topbar -->
        <div class="topbar shadow-sm">
            <button class="btn btn-outline-primary d-md-none" id="sidebarToggle">
                ☰ Menu
            </button>
            <h5>@yield('title', 'Admin Dashboard')</h5>
            <span><i class="fas fa-user-shield"></i> Admin</span>
        </div>

        <div class="mt-4">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sidebar = document.querySelector(".sidebar");
            const overlay = document.querySelector(".sidebar-overlay");
            const toggleBtn = document.getElementById("sidebarToggle");

            toggleBtn.addEventListener("click", function () {
                sidebar.classList.toggle("active");
                overlay.classList.toggle("active");
            });

            overlay.addEventListener("click", function () {
                sidebar.classList.remove("active");
                overlay.classList.remove("active");
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
