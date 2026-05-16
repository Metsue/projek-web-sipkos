<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="SIPKOS - Sistem Informasi Pencarian dan Pemesanan Kos Berbasis Web" />
    <title>{{ $title ?? 'SIPKOS' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://unpkg.com/alpinejs@3.13.0/dist/cdn.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/axios@1.6.4/dist/axios.min.js" defer></script>
        <style>
            :root {
                color-scheme: light;
            }
            .bg-surface { background-color: #f8fafc; }
            .btn-primary { display: inline-flex; align-items: center; justify-content: center; border-radius: 9999px; background-color: #2563eb; color: #ffffff; font-weight: 600; text-decoration: none; }
            .btn-primary:hover { background-color: #1d4ed8; }
            .card-surface { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.5rem; box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08); padding: 1.5rem; }
            .shadow-soft { box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08); }
            .bg-primary-50 { background-color: #eff6ff; }
            .bg-primary-100 { background-color: #dbeafe; }
            .bg-primary-200 { background-color: #bfdbfe; }
            .bg-primary-500 { background-color: #3b82f6; }
            .bg-primary-600 { background-color: #2563eb; }
            .bg-primary-700 { background-color: #1d4ed8; }
            .text-primary-600 { color: #2563eb; }
            .text-primary-700 { color: #1d4ed8; }
            .text-primary-800 { color: #1e40af; }
            .border-primary-200 { border-color: #bfdbfe; }
            .hover\:bg-primary-600:hover { background-color: #2563eb !important; }
            .hover\:border-primary-200:hover { border-color: #bfdbfe !important; }
            .hover\:text-primary-600:hover { color: #2563eb !important; }
        </style>
        <script>console.log('SIPKOS fallback assets loaded');</script>
    @endif
</head>
<body class="min-h-screen bg-surface text-slate-900">
    @include('components.navbar')

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot ?? $slot ?? '' }}
        @yield('content')
    </div>
</body>
</html>
