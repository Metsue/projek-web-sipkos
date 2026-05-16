<nav class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/95 backdrop-blur-xl shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-slate-900">
            <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-primary-50 text-primary-600 shadow-sm">
                <span class="text-lg font-semibold">S</span>
            </div>
            <div>
                <p class="text-lg font-semibold">SIPKOS</p>
                <p class="text-sm text-slate-500">Booking Kos Modern</p>
            </div>
        </a>

        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-700 hover:text-primary-600 transition">Home</a>
            <a href="{{ route('kos.index') }}" class="text-sm font-semibold text-slate-700 hover:text-primary-600 transition">Daftar Kos</a>
            @auth
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-700 hover:text-primary-600 transition">My Booking</a>
            @endauth
        </div>

        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-primary-200 hover:text-primary-600">Halo, {{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-primary-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-primary-200 hover:text-primary-600">Login</a>
                <a href="{{ route('register') }}" class="rounded-full bg-primary-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-600">Register</a>
            @endauth
        </div>
    </div>
</nav>
