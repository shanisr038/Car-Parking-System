<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Parking System</title>

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 240px;
            --primary: #2563eb;
            --accent: #06b6d4;
            --bg-light: #f9fafb;
            --bg-dark: #111827;
            --card-light: #fff;
            --card-dark: #1f2937;
            --text-light: #111;
            --text-dark: #f3f4f6;
        }

        body {
            font-family: "Inter", sans-serif;
            background: var(--bg-light);
            color: var(--text-light);
            transition: background 0.3s ease, color 0.3s ease;
            overflow-x: hidden;
        }

        @media (prefers-color-scheme: dark) {
            body { background: var(--bg-dark); color: var(--text-dark); }
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(0,0,0,0.1);
            z-index: 1040;
            transition: width 0.3s ease;
        }
        .sidebar.collapsed { width: 70px; }
        .sidebar-header { text-align: center; padding: 16px; font-weight: 700; background: var(--primary); color: white; }
        .nav-link { display: flex; align-items: center; gap: 10px; padding: 12px 18px; margin: 5px 10px; border-radius: 8px; color: #333; text-decoration: none; transition: all 0.25s ease; }
        .nav-link:hover { background: var(--accent); color: white; }
        .nav-link.active { background: var(--primary); color: white; }
        .nav-link i { font-size: 18px; min-width: 25px; text-align: center; }
        .sidebar.collapsed .nav-link span { display: none; }

        /* Top Navbar */
        .top-navbar {
            position: fixed;
            left: var(--sidebar-width);
            right: 0;
            top: 0;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            padding: 0 20px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            z-index: 1030;
            transition: left 0.3s ease;
        }
        .sidebar.collapsed ~ .top-navbar { left: 70px; }
        @media (prefers-color-scheme: dark) {
            .top-navbar { background: rgba(17,24,39,0.8); border-bottom: 1px solid rgba(255,255,255,0.05); }
        }

        /* Main content */
        .main-content { margin-left: var(--sidebar-width); padding: 90px 30px 30px 30px; transition: margin-left 0.3s ease; }
        .sidebar.collapsed ~ .main-content { margin-left: 70px; }

        /* Cards hover */
        .card { border-radius: 18px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); transition: transform 0.25s ease; }
        .card:hover { transform: translateY(-4px); }

        /* Footer */
        footer { text-align: center; margin-top: 50px; padding: 15px; color: #777; font-size: 0.9rem; border-top: 1px solid rgba(0,0,0,0.05); }
        @media (prefers-color-scheme: dark) { footer { color: #aaa; border-top: 1px solid rgba(255,255,255,0.05); } }

        /* Dashboard buttons */
        .dashboard-btn { padding: 20px; font-size: 1rem; border-radius: 12px; font-weight: 600; transition: all 0.25s ease; }
        .dashboard-btn i { margin-right: 8px; }
        .dashboard-btn:hover { transform: translateY(-3px); }
    </style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar" class="sidebar">
    <div class="sidebar-header">🚗 Smart Parking</div>
    <nav class="nav flex-column mt-3">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a href="{{ route('vehicles.index') }}" class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
            <i class="bi bi-car-front"></i><span>Vehicles</span>
        </a>
        <a href="{{ route('slots.index') }}" class="nav-link {{ request()->routeIs('slots.*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i><span>Slots</span>
        </a>
        <a href="{{ route('report') }}" class="nav-link {{ request()->routeIs('report') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i><span>Reports</span>
        </a>
        <a href="{{ route('checkin.form') }}" class="nav-link {{ request()->routeIs('checkin.form') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-right"></i><span>Check In</span>
        </a>
        <!-- ✅ Checkout Button -->
        <a href="{{ route('checkout.form') }}" class="nav-link {{ request()->routeIs('checkout.form') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-right"></i><span>Check Out</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-link">
            <i class="bi bi-person-circle"></i><span>Profile</span>
        </a>
        <a href="{{ route('logout') }}" class="nav-link text-danger">
            <i class="bi bi-door-closed"></i><span>Logout</span>
        </a>
    </nav>
</div>

<!-- Top Navbar -->
<div class="top-navbar">
    <button id="toggleSidebar" class="btn btn-outline-secondary"><i class="bi bi-list"></i></button>
    <div><strong>{{ session('admin.name') ?? 'Admin' }}</strong></div>
</div>

<!-- Main Content -->
<div class="main-content">
    @yield('content')

    {{-- Example dashboard buttons --}}
    @if(request()->routeIs('dashboard'))
    <div class="row mb-4">
        <div class="col-md-3">
            <a href="{{ route('checkin.form') }}" class="btn btn-primary dashboard-btn w-100">
                <i class="bi bi-box-arrow-in-right"></i> Check In
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('checkout.form') }}" class="btn btn-warning dashboard-btn w-100">
                <i class="bi bi-box-arrow-right"></i> Check Out
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('slots.index') }}" class="btn btn-success dashboard-btn w-100">
                <i class="bi bi-grid"></i> Slots
            </a>
        </div>
    </div>
    @endif

    <footer>
        © {{ date('Y') }} Smart Parking — Crafted with 💙 by Arslan
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));
</script>

</body>
</html>
