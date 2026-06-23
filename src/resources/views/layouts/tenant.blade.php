<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            padding-top: 70px;
            background-color: #f8fafc;
            color: #334155;
        }

        .navbar {
            background-color: white !important;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar-brand {
            color: #1e293b !important;
            font-weight: 600;
            font-size: 1.25rem;
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #3b82f6 !important;
        }

        .house-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: white;
            transition: all .2s ease;
            overflow: hidden;
        }

        .house-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
            border-color: #cbd5e1;
        }

        .house-card img {
            height: 200px;
            object-fit: cover;
        }

        .card-footer .btn {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            background-color: #3b82f6;
            border: none;
            color: white;
            font-size: 0.875rem;
        }

        .card-footer .btn:hover {
            background-color: #2563eb;
        }

        .hero-section {
            background-color: #1e293b;
            border-radius: 16px;
            padding: 3rem 2rem;
            color: white;
            margin-bottom: 2rem;
        }

        .reservation-box {
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
        }

        .btn-primary {
            background-color: #3b82f6;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .section-title {
            color: #1e293b;
            font-weight: 600;
        }

        .price-tag {
            background-color: #dc2626;
            color: white;
            padding: 4px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .location-badge {
            background-color: #059669;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .carousel-item img {
            border-radius: 12px;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0,0,0,0.5);
            border-radius: 4px;
            width: 32px;
            height: 32px;
        }

        footer {
            background-color: #1e293b !important;
            margin-top: 3rem;
        }

        .dropdown-menu {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px rgba(0,0,0,.1);
        }

        .feature-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
        }

        .feature-icon {
            color: #3b82f6;
            margin-bottom: 1rem;
        }

        .stats-section {
            background-color: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 2rem;
        }

        .pagination {
            gap: 4px;
        }

        .pagination .page-link {
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-weight: 500;
            padding: 8px 12px;
            margin: 0;
            border-radius: 6px;
            transition: all 0.2s ease;
            font-size: 0.875rem;
            min-width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination .page-link:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #475569;
            text-decoration: none;
        }

        .pagination .page-item.active .page-link {
            background-color: #3b82f6;
            border-color: #3b82f6;
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
            border-color: #e2e8f0;
        }

        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            border-radius: 6px;
        }

        /* Özel ileri/geri buton stilleri */
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            width: 40px;
            padding: 0;
        }

        .pagination .page-item:first-child .page-link i,
        .pagination .page-item:last-child .page-link i {
            font-size: 0.75rem;
        }

        /* Pagination span'lar için */
        .pagination .page-item .page-link span {
            font-size: 0.75rem;
        }

        /* Table Styles */
        .table {
            border-color: #e2e8f0;
        }

        .table th {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #1e293b;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 12px 16px;
        }

        .table td {
            border-color: #e2e8f0;
            padding: 12px 16px;
            vertical-align: middle;
        }

        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .alert-success {
            background-color: #f0fdf4;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        .alert-danger {
            background-color: #fef2f2;
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 4px 8px;
        }

        .btn-sm {
            padding: 4px 12px;
            font-size: 0.75rem;
            border-radius: 6px;
            font-weight: 500;
        }

        .review-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
        }

        .rating .fas.fa-star {
            color: #f59e0b;
        }

        .rating .far.fa-star {
            color: #d1d5db;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-home me-2"></i>{{ config('app.name', 'TinyHouse') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i>Giriş Yap</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}"><i class="fas fa-user-plus me-1"></i>Kayıt Ol</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                @if(Auth::user()->role === 'admin')
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-cog me-2"></i>Admin Paneli</a>
                                @elseif(Auth::user()->role === 'owner')
                                    <a class="dropdown-item" href="{{ route('owner.dashboard') }}"><i class="fas fa-house-user me-2"></i>Ev Sahibi Paneli</a>
                                @else
                                    <a class="dropdown-item" href="{{ route('tenant.reservations.index') }}"><i class="fas fa-calendar-check me-2"></i>Rezervasyonlarım</a>
                                @endif
                                <a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-edit me-2"></i>Profil</a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); this.closest('form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>Çıkış Yap
                                    </a>
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="py-4">
        <div class="container">
            <p class="m-0 text-center text-white">
                Copyright &copy; {{ config('app.name', 'TinyHouse') }} {{ date('Y') }}
            </p>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // SweetAlert2 for delete/cancel confirmation
        document.addEventListener('DOMContentLoaded', function () {
            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Emin misiniz?',
                        text: "Bu rezervasyonu iptal etmek istediğinizden emin misiniz?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Evet, iptal et!',
                        cancelButtonText: 'Vazgeç'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
