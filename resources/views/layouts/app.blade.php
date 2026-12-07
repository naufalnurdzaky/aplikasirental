<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PalRent - Sewa Mobil Terpercaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 font-sans">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="bg-blue-600 text-white font-bold px-2.5 py-1 rounded-lg text-lg">PR</span>
                <span class="font-bold text-xl text-slate-900">Pal<span class="text-blue-600">Rent</span></span>
            </a>
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}#armada"
                    class="text-sm font-medium text-slate-600 hover:text-blue-600">Armada Kami</a>
                <a href="{{ route('home') }}#keunggulan"
                    class="text-sm font-medium text-slate-600 hover:text-blue-600">Keunggulan</a>
                @auth
                    <a href="{{ route('admin.vehicles.index') }}"
                        class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                        Panel Admin
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-slate-900 text-slate-400 py-10 mt-16">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm">
            <p class="text-white font-semibold text-base mb-1">PalRent</p>
            <p>Layanan Sewa Mobil Lepas Kunci &amp; Dengan Sopir Area Jabodetabek</p>
            <p class="mt-4 text-xs text-slate-500">
                &copy; {{ date('Y') }} Projek Akhir Pemrograman Web. All rights reserved.
            </p>
        </div>
    </footer>
</body>

</html>