<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PalRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col no-print">
            <div class="p-6 border-b border-slate-800">
                <a href="{{ route('home') }}" class="text-xl font-bold text-white">Pal<span class="text-blue-400">Rent</span></a>
                <p class="text-xs text-slate-400 mt-1">Login sebagai: {{ auth()->user()->name }}</p>
            </div>
            <nav class="flex-1 p-4 space-y-1.5 text-sm">
                <a href="{{ route('admin.vehicles.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.vehicles.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                    Data Kendaraan
                </a>
                <a href="{{ route('admin.rentals.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.rentals.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                    Pemesanan
                </a>
                <a href="{{ route('admin.returns.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.returns.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                    Pengembalian &amp; Denda
                </a>
                <a href="{{ route('admin.reports.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800' }}">
                    Laporan
                </a>
            </nav>
            <div class="p-4 border-t border-slate-800 space-y-2">
                <a href="{{ route('home') }}" class="block text-center bg-slate-800 hover:bg-slate-700 text-white text-xs py-2.5 rounded-lg">
                    Lihat Web Publik &rarr;
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-center bg-red-600/90 hover:bg-red-600 text-white text-xs font-semibold py-2.5 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm no-print">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm no-print">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm no-print">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
