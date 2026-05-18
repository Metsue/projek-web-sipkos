<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIPKOS</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css">
    
    <!-- Custom CSS -->
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        :root {
            --primary-color: #3498db;
            --secondary-color: #e8f4f8;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }
        
        body {
            background-color: #f8fbff;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        /* Navbar Styling */
        .navbar {
            background: linear-gradient(135deg, #fff 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 10px rgba(52, 152, 219, 0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: var(--dark-color) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, #3498db 50%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .hero h1 {
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        
        /* Card Styling */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(52, 152, 219, 0.2);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #3498db 100%);
            color: white;
            border: none;
        }
        
        /* Footer Styling */
        .footer {
            background: linear-gradient(135deg, var(--dark-color) 0%, #34495e 100%);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer-link {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-link:hover {
            color: var(--primary-color);
        }
        
        /* Forms */
        .form-control, .form-select {
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        
        /* Alert Messages */
        .alert {
            border: none;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        /* Button Styles */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        /* Badge */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .badge-success {
            background-color: var(--success-color);
        }
        
        .badge-danger {
            background-color: var(--danger-color);
        }
        
        .badge-warning {
            background-color: var(--warning-color);
            color: white;
        }
        
        /* Table */
        .table {
            color: var(--dark-color);
        }
        
        .table thead {
            background-color: var(--secondary-color);
            color: var(--dark-color);
        }
        
        .table tbody tr {
            border-bottom: 1px solid #ecf0f1;
        }
        
        .table tbody tr:hover {
            background-color: #f0f8ff;
        }
        
        /* Pagination */
        .pagination {
            gap: 0.5rem;
        }
        
        .pagination .page-link {
            color: var(--primary-color);
            border-color: #ecf0f1;
            border-radius: 8px;
        }
        
        .pagination .page-link:hover {
            background-color: var(--secondary-color);
            color: var(--primary-color);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .shadow-soft {
            box-shadow: 0 16px 35px rgba(15, 23, 42, 0.08);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .navbar-brand {
                font-size: 1.2rem;
            }
        }
    </style>
    
    @stack('css')
</head>
<body>
    <!-- Navbar -->
    <nav class="sticky-top bg-white shadow-sm">
        <div class="container mx-auto flex flex-wrap items-center justify-between gap-4 px-4 py-4">
            <a class="flex items-center gap-2 text-xl font-bold text-primary-700" href="{{ route('home') }}">
                <i class="fas fa-building"></i>
                <span>SIPKOS</span>
            </a>

            <div class="hidden items-center justify-center gap-4 md:flex">
                <a class="text-sm font-medium text-slate-700 transition hover:text-primary-600" href="{{ route('home') }}">Beranda</a>
                <a class="text-sm font-medium text-slate-700 transition hover:text-primary-600" href="{{ route('kos.index') }}">Cari Kos</a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a class="text-sm font-medium text-slate-700 transition hover:text-primary-600" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @else
                        <a class="text-sm font-medium text-slate-700 transition hover:text-primary-600" href="{{ route('user.dashboard') }}">Dashboard</a>
                        <a class="text-sm font-medium text-slate-700 transition hover:text-primary-600" href="{{ route('booking.my-bookings') }}">Booking Saya</a>
                    @endif
                @endauth
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <div class="hidden items-center gap-3 md:flex">
                        <span class="text-sm text-slate-700">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full bg-primary-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-700">Logout</button>
                        </form>
                    </div>
                @else
                    <a class="text-sm font-medium text-slate-700 transition hover:text-primary-600" href="{{ route('login') }}">Login</a>
                    <a class="rounded-full bg-primary-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-700" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Messages -->
    @if ($errors->any())
        <div class="container mt-4">
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if (session('success'))
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="container mt-4">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-building text-primary"></i> SIPKOS
                    </h5>
                    <p class="text-muted">Sistem Informasi Pencarian dan Pemesanan Kos terpercaya untuk memudahkan Anda menemukan kos impian.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Menu Utama</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="footer-link">Beranda</a></li>
                        <li><a href="{{ route('kos.index') }}" class="footer-link">Cari Kos</a></li>
                        <li><a href="{{ route('login') }}" class="footer-link">Login</a></li>
                        <li><a href="{{ route('register') }}" class="footer-link">Daftar</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Hubungi Kami</h5>
                    <p class="text-muted">
                        <i class="fas fa-envelope"></i> info@sipkos.com<br>
                        <i class="fas fa-phone"></i> +62 812 3456 7890<br>
                        <i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia
                    </p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="text-muted mb-0">&copy; 2024 SIPKOS. Semua hak dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
    
    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY', '') }}&libraries=places"></script>
    
    <!-- Custom JS -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                if (alert.classList.contains('alert-dismissible')) {
                    setTimeout(function() {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }, 5000);
                }
            });
        });
    </script>
    
    @stack('js')
</body>
</html>

