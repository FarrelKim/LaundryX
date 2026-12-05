<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'LaundryX - Pengelolaan Laundry')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --danger: #f5365c;
            --success: #2dce89;
            --warning: #fb6340;
            --info: #11cdef;
            --light: #ffffff;
            --dark: #1f2937;
        }

        body {
            background-color: #f9fafb;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #ffffff 0%, #f3f4f6 100%);
            color: #1f2937;
            padding: 20px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            border-right: 1px solid #e5e7eb;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 5px;
        }

        .sidebar .brand {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2563eb;
        }

        .sidebar .brand i {
            font-size: 28px;
        }

        .sidebar .nav-item {
            margin-bottom: 5px;
        }

        .sidebar .nav-link {
            color: #6b7280;
            padding: 12px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .sidebar .nav-link:hover {
            color: #1f2937;
            background-color: #e5e7eb;
        }

        .sidebar .nav-link.active {
            color: white;
            background: linear-gradient(180deg, #2563eb 0%, #1e40af 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }

        .sidebar .nav-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 20px 0;
        }

        .sidebar .logout-btn {
            margin-top: 30px;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        /* Header */
        .navbar-atlantis {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #2563eb;
        }

        .navbar-atlantis .navbar-title {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
        }

        .navbar-atlantis .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar-atlantis .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        /* Notification Badge */
        .badge-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
        }

        .notification-dropdown {
            max-height: 400px;
            overflow-y: auto;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .notification-dropdown .dropdown-item {
            cursor: pointer;
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }

        .notification-dropdown .dropdown-item:hover {
            background-color: #f0f2f5 !important;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background: white;
        }

        .card:hover {
            box-shadow: 0 1.5rem 4rem rgba(0, 0, 0, 0.12);
            transform: translateY(-3px);
        }

        .card-header {
            background: white !important;
            border-bottom: 2px solid #2563eb !important;
            padding: 20px !important;
            font-weight: 600;
            color: #1f2937;
        }

        .card-body {
            padding: 25px !important;
        }

        /* Stats Card */
        .stats-card {
            border-radius: 10px;
            padding: 25px;
            color: white;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 0;
        }

        .stats-card > * {
            position: relative;
            z-index: 1;
        }

        .stats-card.bg-primary {
            background: linear-gradient(180deg, #2563eb 0%, #1e40af 100%);
        }

        .stats-card.bg-secondary {
            background: linear-gradient(180deg, var(--secondary) 0%, #6c28d9 100%);
        }

        .stats-card.bg-success {
            background: linear-gradient(180deg, var(--success) 0%, #1db584 100%);
        }

        .stats-card.bg-danger {
            background: linear-gradient(180deg, var(--danger) 0%, #e41d3d 100%);
        }

        .stats-card.bg-warning {
            background: linear-gradient(180deg, var(--warning) 0%, #f0481e 100%);
        }

        .stats-card .stat-label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.85;
            margin-bottom: 10px;
        }

        .stats-card .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stats-card .stat-icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 48px;
            opacity: 0.2;
        }

        /* Tables */
        .table-atlantis {
            color: var(--dark);
        }

        .table-atlantis thead th {
            border-bottom: 2px solid #e9ecef;
            color: var(--dark);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            background-color: #f7fafc;
        }

        .table-atlantis tbody td {
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
            padding: 15px !important;
        }

        .table-atlantis tbody tr:hover {
            background-color: #f7fafc;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(180deg, #2563eb 0%, #1e40af 100%);
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(180deg, #1e40af 0%, #1e3a8a 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            color: white;
        }

        .btn-secondary {
            background: white;
            color: #2563eb;
            border: 2px solid #2563eb;
            border-radius: 5px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #f0f9ff;
            color: #1e40af;
            border-color: #1e40af;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 4px;
        }

        .btn-warning {
            background: linear-gradient(180deg, var(--warning) 0%, #f0481e 100%);
            color: white;
            border: none;
        }

        .btn-warning:hover {
            color: white;
        }

        .btn-danger {
            background: linear-gradient(180deg, var(--danger) 0%, #e41d3d 100%);
            color: white;
            border: none;
        }

        .btn-danger:hover {
            color: white;
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge.bg-primary {
            background: linear-gradient(180deg, var(--primary) 0%, #3a5fd4 100%) !important;
        }

        .badge.bg-success {
            background: linear-gradient(180deg, var(--success) 0%, #1db584 100%) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(180deg, var(--warning) 0%, #f0481e 100%) !important;
        }

        .badge.bg-danger {
            background: linear-gradient(180deg, var(--danger) 0%, #e41d3d 100%) !important;
        }

        /* Forms */
        .form-control, .form-select {
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 10px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: linear-gradient(180deg, rgba(45, 206, 137, 0.1) 0%, rgba(29, 181, 132, 0.1) 100%);
            color: #1db584;
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background: linear-gradient(180deg, rgba(245, 54, 92, 0.1) 0%, rgba(228, 29, 61, 0.1) 100%);
            color: #e41d3d;
            border-left: 4px solid var(--danger);
        }

        .alert-warning {
            background: linear-gradient(180deg, rgba(251, 99, 64, 0.1) 0%, rgba(240, 72, 30, 0.1) 100%);
            color: #f0481e;
            border-left: 4px solid var(--warning);
        }

        .alert-info {
            background: linear-gradient(180deg, rgba(17, 205, 239, 0.1) 0%, rgba(0, 184, 210, 0.1) 100%);
            color: #00b8d2;
            border-left: 4px solid var(--info);
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
        }

        .pagination .page-link {
            color: var(--primary);
            border: 1px solid #e9ecef;
            border-radius: 5px;
            margin: 0 3px;
        }

        .pagination .page-link:hover {
            background: var(--primary);
            color: white;
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .navbar-atlantis {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    @auth
    <div class="d-flex">
        @include('partials.sidebar')

        <!-- Main Content -->
        <main class="main-content grow">
            <!-- Header -->
            <div class="navbar-atlantis">
                <div class="navbar-title">@yield('title', 'Dashboard')</div>
                <div class="d-flex align-items-center gap-3">
                    <!-- Notification Bell -->
                    @php
                        $unreadCount = auth()->user()->notifikasis()->unread()->count();
                    @endphp
                    <div class="dropdown">
                        <button class="btn btn-ghost-secondary btn-icon btn-sm" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                            @if($unreadCount > 0)
                            <span class="badge bg-danger badge-notification">{{ $unreadCount }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown" style="min-width: 300px;">
                            <li class="dropdown-header">
                                <strong>Notifikasi</strong>
                                @if($unreadCount > 0)
                                <span class="badge bg-danger ms-2">{{ $unreadCount }} baru</span>
                                @endif
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @php
                                $recentNotif = auth()->user()->notifikasis()->latest()->limit(5)->get();
                            @endphp
                            @forelse($recentNotif as $notif)
                            <li>
                                <a class="dropdown-item {{ $notif->status === 'unread' ? 'bg-light' : '' }}" href="{{ route('notification.open', $notif->id) }}">
                                    @php $tipeInfo = $notif->getTipeInfo(); @endphp
                                    <span class="badge bg-{{ $tipeInfo['color'] }} me-2">{{ $tipeInfo['icon'] }}</span>
                                    <small class="d-block">{{ $notif->pesan }}</small>
                                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                </a>
                            </li>
                            @empty
                            <li class="dropdown-item text-center text-muted py-3">
                                <i class="fas fa-inbox me-2"></i>Tidak ada notifikasi
                            </li>
                            @endforelse
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-center small" href="{{ route('admin.notification.index') }}">
                                    <i class="fas fa-history me-2"></i>Lihat Semua Notifikasi
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="user-info">
                        <div>
                            <small class="text-muted d-block">{{ auth()->user()->role }}</small>
                            <strong>{{ auth()->user()->nama }}</strong>
                        </div>
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}</div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
