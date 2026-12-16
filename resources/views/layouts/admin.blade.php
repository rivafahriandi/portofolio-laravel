<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin Panel</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
            background: linear-gradient(180deg, #0b192f 0%, #102342 100%);
            color: #e2e8f0;
        }

        .admin-topbar-wrap {
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 16px 0;
        }

        .admin-nav-shell {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(37, 99, 235, 0.16);
            border-radius: 20px;
            padding: 10px 18px;
            box-shadow: 0 14px 36px rgba(2, 8, 23, 0.28);
        }

        .admin-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #0f2544;
            font-weight: 800;
            font-size: 17px;
            text-decoration: none;
        }

        .admin-brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .admin-nav-pills {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .admin-nav-pills a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 9999px;
            color: #0f2544;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .admin-nav-pills a:hover {
            background: #e6f0ff;
            color: #1d4ed8;
        }

        .admin-nav-pills a.active {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28);
        }

        .admin-user-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 9999px;
            background: #eef5ff;
            color: #0f2544;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid rgba(37, 99, 235, 0.16);
        }

        .admin-page-header {
            padding: 12px 0 22px;
        }

        .admin-page-title {
            color: #f8fafc;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .admin-content-wrap h1,
        .admin-content-wrap h2,
        .admin-content-wrap h3,
        .admin-content-wrap h4,
        .admin-content-wrap h5 {
            color: #f8fafc;
        }

        .admin-content-wrap .card {
            background: #ffffff;
            color: #334155;
            border-radius: 20px !important;
            border: 1px solid rgba(37, 99, 235, 0.12) !important;
            box-shadow: 0 18px 44px rgba(2, 8, 23, 0.26) !important;
            overflow: hidden;
        }

        .admin-content-wrap .card h1,
        .admin-content-wrap .card h2,
        .admin-content-wrap .card h3,
        .admin-content-wrap .card h4,
        .admin-content-wrap .card h5,
        .admin-content-wrap .card label {
            color: #0f2544;
        }

        .admin-content-wrap .table thead th {
            background-color: #eef5ff;
            color: #0f2544;
            font-weight: 700;
            border-bottom: 1px solid rgba(37, 99, 235, 0.14);
            padding: 14px 16px;
        }

        .admin-content-wrap .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
        }

        .admin-content-wrap .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 9999px;
            font-weight: 600;
            padding: 8px 18px;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.3);
        }

        .admin-content-wrap .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
        }

        .admin-content-wrap .form-control,
        .admin-content-wrap .form-select {
            border-radius: 12px;
            border-color: rgba(37, 99, 235, 0.22);
            padding: 10px 14px;
        }

        .admin-content-wrap .form-control:focus,
        .admin-content-wrap .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        }

        @media (max-width: 991px) {
            .admin-nav-pills {
                flex-wrap: wrap;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <header class="admin-topbar-wrap">
        <div class="container">
            <div class="admin-nav-shell">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                        <span class="admin-brand-icon"><i class="bi bi-grid-1x2-fill"></i></span>
                        <span>Admin Panel</span>
                    </a>

                    <ul class="admin-nav-pills d-none d-lg-flex">
                        <li>
                            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                               href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"
                               href="{{ route('admin.articles.index') }}">
                                <i class="bi bi-newspaper"></i> Artikel
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                               href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people"></i> User
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}"
                               href="{{ route('admin.mahasiswa.index') }}">
                                <i class="bi bi-mortarboard"></i> Mahasiswa
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('beranda') }}" target="_blank">
                                <i class="bi bi-globe"></i> Lihat Website
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-outline-primary d-lg-none rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#mobileAdminNav">
                            <i class="bi bi-list fs-5"></i>
                        </button>

                        <div class="dropdown">
                            <button class="admin-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle text-primary"></i>
                                <span>{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3">
                                            <i class="bi bi-box-arrow-right me-2 text-danger"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="collapse d-lg-none" id="mobileAdminNav">
                    <ul class="admin-nav-pills pt-2">
                        <li><a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li><a class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">Artikel</a></li>
                        <li><a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">User</a></li>
                        <li><a class="{{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}" href="{{ route('admin.mahasiswa.index') }}">Mahasiswa</a></li>
                        <li><a href="{{ route('beranda') }}" target="_blank">Lihat Website</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <main class="pb-5">
        <div class="container admin-content-wrap">
            <div class="admin-page-header">
                <h1 class="admin-page-title">@yield('title', 'Dashboard')</h1>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
