<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo List by Fajar</title>

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Google Fonts (Poppins) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bs-body-font-family: 'Poppins', sans-serif;
            --bg-color: #f4f7fd;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --text-color: #171717;
            --subtle-text-color: #6c757d;
            --border-color: #e9ecef;
            --primary-accent: #4f46e5;
            --primary-accent-soft: #eef2ff;
        }
        body { background-color: var(--bg-color); color: var(--text-color); }
        .sidebar { width: 260px; min-height: 100vh; background-color: var(--sidebar-bg); padding: 20px; border-right: 1px solid var(--border-color); flex-shrink: 0; }
        .main-content { flex-grow: 1; padding: 24px; display: flex; flex-direction: column; }
        .main-header { flex-shrink: 0; }
        .content-body { flex-grow: 1; }
        .nav-link { color: var(--subtle-text-color); font-weight: 500; padding: 10px 15px; border-radius: 8px; margin-bottom: 4px; }
        .nav-link.active, .nav-link:hover { color: var(--primary-accent); background-color: var(--primary-accent-soft); }
        .card { border: 1px solid var(--border-color); box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.05); transition: all 0.2s ease-in-out; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 4px 8px 0 rgb(0 0 0 / 0.07); }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar d-flex flex-column">
            <a href="{{ route('tasks.index') }}" class="mb-4 text-decoration-none h4 text-dark fw-bold">Todo List</a>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item"><h6 class="text-muted small text-uppercase px-3 mt-3 mb-2">Menu Utama</h6></li>
                <li class="nav-item">
                    <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                        <i class="bi bi-columns-gap me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tasks.completed') }}" class="nav-link {{ request()->routeIs('tasks.completed') ? 'active' : '' }}">
                        <i class="bi bi-check2-square me-2"></i> Arsip Selesai
                    </a>
                </li>
                <li class="nav-item"><h6 class="text-muted small text-uppercase px-3 mt-4 mb-2">Akun</h6></li>
                <li class="nav-item">
                    <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.index') ? 'active' : '' }}">
                        <i class="bi bi-gear me-2"></i> Pengaturan
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header d-flex justify-content-end align-items-center mb-4">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <strong>{{ Auth::user()->name ?? 'Guest' }}</strong>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign out</a></li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </ul>
                </div>
            </header>
            <div class="content-body">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    
    <!-- CRITICAL FIX: This directive will render any scripts pushed from other views -->
    @stack('scripts')
</body>
</html>