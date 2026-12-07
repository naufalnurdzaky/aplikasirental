@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span
                class="inline-block bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                Sewa Mobil Jakarta &amp; Jabodetabek
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">
                Sewa Mobil Nyaman, Cepat &amp; Harga Transparan
            </h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-base md:text-lg mb-8">
                Pilihan armada terbaru mulai dari City Car, MPV keluarga, SUV tangguh, hingga Luxury VIP. Pesan online dalam
                hitungan menit.
            </p>

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('home') }}#armada"
                class="bg-white p-3 rounded-2xl shadow-xl max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-3 text-slate-800">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama mobil..."
                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <select name="kategori"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
                <select name="transmisi"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Transmisi</option>
                    <option value="Automatic" {{ request('transmisi') == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                    <option value="Manual" {{ request('transmisi') == 'Manual' ? 'selected' : '' }}>Manual</option>
                </select>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-xl text-sm transition">
                    Cari Armada
                </button>
            </form>
        </div>
    </section>

    <!-- Alerts -->
    <div class="max-w-7xl mx-auto px-4 mt-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Katalog Armada -->
    <section id="armada" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Pilihan Armada Sewa Mobil Jakarta</h2>
                <p class="text-slate-500 text-sm mt-1">Semua unit terawat rutin, bersih, dan siap jalan.</p>
            </div>
            @if(request()->hasAny(['cari', 'kategori', 'transmisi']))
                <a href="{{ route('home') }}#armada" class="text-sm text-blue-600 hover:underline mt-2 md:mt-0">Reset Filter</a>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($vehicles as $car)
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                    <div class="relative h-52 bg-slate-200">
                        <img src="{{ $car->gambar ?: 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=800&q=80' }}"
                            alt="{{ $car->nama_mobil }}" class="w-full h-full object-cover">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur text-slate-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                            {{ $car->kategori }}
                        </span>
                        <span
                            class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full {{ $car->status == 'tersedia' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                            {{ ucfirst($car->status) }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs text-slate-500 font-medium">{{ $car->merk }} &bull; {{ $car->tahun }} &bull;
                            {{ $car->plat_nomor }}</div>
                        <h3 class="text-lg font-bold text-slate-900 mt-0.5">{{ $car->nama_mobil }}</h3>

                        <div class="grid grid-cols-2 gap-2 my-4 text-xs text-slate-600 bg-slate-50 p-3 rounded-xl">
                            <div>Transmisi: <strong class="text-slate-800">{{ $car->transmisi }}</strong></div>
                            <div>Kapasitas: <strong class="text-slate-800">{{ $car->kapasitas }} Kursi</strong></div>
                            <div class="col-span-2 text-slate-500">Denda telat: <strong class="text-red-600">Rp
                                    {{ number_format($car->denda_per_hari, 0, ',', '.') }}/hari</strong></div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-xs text-slate-500 block">Harga Sewa</span>
                                <span class="text-xl font-extrabold text-blue-600">Rp
                                    {{ number_format($car->harga_per_hari, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-500">/hari</span>
                            </div>
                            @if($car->status == 'tersedia')
                                <button
                                    onclick="openBookingModal({{ $car->id }}, '{{ addslashes($car->nama_mobil) }}', {{ $car->harga_per_hari }})"
                                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">
                                    Sewa Sekarang
                                </button>
                            @else
                                <button disabled
                                    class="bg-slate-200 text-slate-500 text-sm font-semibold px-4 py-2.5 rounded-xl cursor-not-allowed">
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-slate-500">Armada tidak ditemukan.</div>
            @endforelse
        </div>
    </section>

    <!-- Keunggulan -->
    <section id="keunggulan" class="bg-white border-t border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6">
                <h3 class="font-bold text-lg text-slate-900 mb-2">Armada Prima &amp; Terbaru</h3>
                <p class="text-sm text-slate-600">Unit selalu diservis berkala dan dibersihkan sebelum serah terima.</p>
            </div>
            <div class="p-6">
                <h3 class="font-bold text-lg text-slate-900 mb-2">Harga Transparan</h3>
                <p class="text-sm text-slate-600">Estimasi biaya sewa dan tarif denda keterlambatan tampil jelas sejak awal.
                </p>
            </div>
            <div class="p-6">
                <h3 class="font-bold text-lg text-slate-900 mb-2">Proses Cepat 24 Jam</h3>
                <p class="text-sm text-slate-600">Booking langsung dari website dan dapatkan kode booking instan.</p>
            </div>
        </div>
    </section>

    <!-- Modal Booking -->
    <div id="bookingModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Form Pemesanan Mobil</h3>
                    <p id="modalCarName" class="text-sm text-blue-600 font-medium"></p>
                </div>
                <button onclick="closeBookingModal()"
                    class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form action="{{ route('booking.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <input type="hidden" name="vehicle_id" id="modalVehicleId">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Penyewa</label>
                        <input type="text" name="nama_penyewa" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">NIK / No. KTP</label>
                    <input type="text" name="no_ktp" required class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" required class="w-full border rounded-lg px-3 py-2"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Sewa</label>
                        <input type="date" name="tanggal_sewa" id="tglSewa" value="{{ date('Y-m-d') }}" required
                            onchange="hitungEstimasi()" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali_rencana" id="tglKembali"
                            value="{{ date('Y-m-d', strtotime('+1 day')) }}" required onchange="hitungEstimasi()"
                            class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 flex justify-between items-center">
                    <span class="text-xs text-slate-600">Estimasi Total (<span id="estimasiHari">1</span> hari):</span>
                    <span id="estimasiTotal" class="text-base font-bold text-blue-700">Rp 0</span>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeBookingModal()"
                        class="px-4 py-2 rounded-lg border text-slate-600">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold">Konfirmasi
                        Booking</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentHarga = 0;

        function openBookingModal(id, nama, harga) {
            currentHarga = harga;
            document.getElementById('modalVehicleId').value = id;
            document.getElementById('modalCarName').innerText = nama + ' — Rp ' + harga.toLocaleString('id-ID') + '/hari';
            document.getElementById('bookingModal').classList.remove('hidden');
            document.getElementById('bookingModal').classList.add('flex');
            hitungEstimasi();
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').classList.add('hidden');
            document.getElementById('bookingModal').classList.remove('flex');
        }

        function hitungEstimasi() {
            const s = new Date(document.getElementById('tglSewa').value);
            const e = new Date(document.getElementById('tglKembali').value);
            let diff = Math.ceil((e - s) / (1000 * 60 * 60 * 24));
            if (isNaN(diff) || diff < 1) diff = 1;
            document.getElementById('estimasiHari').innerText = diff;
            document.getElementById('estimasiTotal').innerText = 'Rp ' + (diff * currentHarga).toLocaleString('id-ID');
        }
    </script>
@endsection