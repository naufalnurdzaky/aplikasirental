@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Pengembalian &amp; Hitung Denda Keterlambatan</h1>
    <p class="text-sm text-slate-500">Proses pengembalian kendaraan dan hitung otomatis denda apabila melewati tanggal kembali rencana.</p>
</div>

<!-- Sedang Disewa -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto mb-8">
    <div class="px-5 py-3.5 border-b bg-slate-50 font-bold text-sm text-slate-800">Kendaraan Sedang Disewa</div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs border-b">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Penyewa</th>
                <th class="px-4 py-3">Kendaraan</th>
                <th class="px-4 py-3">Jatuh Tempo</th>
                <th class="px-4 py-3">Tarif Denda/Hari</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($activeRentals as $r)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs font-bold">{{ $r->kode_booking }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $r->nama_penyewa }}</td>
                    <td class="px-4 py-3">{{ $r->vehicle->nama_mobil }} ({{ $r->vehicle->plat_nomor }})</td>
                    <td class="px-4 py-3 font-semibold {{ now()->gt($r->tanggal_kembali_rencana) ? 'text-red-600' : 'text-slate-700' }}">
                        {{ $r->tanggal_kembali_rencana->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 text-red-600 font-medium">Rp {{ number_format($r->vehicle->denda_per_hari, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">
                        <button onclick="openReturnModal({{ $r->id }}, '{{ $r->kode_booking }}', '{{ $r->tanggal_kembali_rencana->format('Y-m-d') }}', {{ $r->total_sewa }}, {{ $r->vehicle->denda_per_hari }})"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">
                            Proses Pengembalian
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-8 text-slate-400">Tidak ada kendaraan yang sedang disewa.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Riwayat Pengembalian Terbaru -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <div class="px-5 py-3.5 border-b bg-slate-50 font-bold text-sm text-slate-800">Riwayat Pengembalian Terbaru</div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs border-b">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Penyewa &amp; Mobil</th>
                <th class="px-4 py-3">Rencana vs Aktual</th>
                <th class="px-4 py-3">Keterlambatan</th>
                <th class="px-4 py-3">Total Denda</th>
                <th class="px-4 py-3">Total Bayar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($completedRentals as $c)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $c->kode_booking }}</td>
                    <td class="px-4 py-3">
                        <div class="font-semibold">{{ $c->nama_penyewa }}</div>
                        <div class="text-xs text-slate-500">{{ $c->vehicle->nama_mobil }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        Rencana: {{ $c->tanggal_kembali_rencana->format('d/m/Y') }}<br>
                        Aktual: <strong>{{ $c->tanggal_kembali_aktual?->format('d/m/Y') }}</strong>
                    </td>
                    <td class="px-4 py-3">
                        @if($c->hari_terlambat > 0)
                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-0.5 rounded-full">{{ $c->hari_terlambat }} hari</span>
                        @else
                            <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded-full">Tepat Waktu</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-red-600 font-semibold">Rp {{ number_format($c->total_denda, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 font-bold text-slate-900">Rp {{ number_format($c->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-6 text-slate-400">Belum ada riwayat pengembalian.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Proses Pengembalian + Kalkulator Denda -->
<div id="returnModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <div>
                <h3 class="text-lg font-bold">Proses Pengembalian</h3>
                <p id="retKode" class="text-xs text-slate-500 font-mono"></p>
            </div>
            <button onclick="document.getElementById('returnModal').classList.add('hidden')" class="text-slate-400 text-xl font-bold">&times;</button>
        </div>

        <form id="returnForm" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Tanggal Kembali Aktual</label>
                <input type="date" name="tanggal_kembali_aktual" id="retTglAktual" value="{{ date('Y-m-d') }}" required onchange="hitungDendaLive()" class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="bg-slate-50 border rounded-xl p-4 space-y-1.5 text-xs">
                <div class="flex justify-between"><span>Jatuh Tempo Rencana:</span> <strong id="retRencana">-</strong></div>
                <div class="flex justify-between"><span>Biaya Sewa Awal:</span> <strong id="retSewa">Rp 0</strong></div>
                <div class="flex justify-between text-red-600"><span>Keterlambatan:</span> <strong id="retTelat">0 hari</strong></div>
                <div class="flex justify-between text-red-600"><span>Denda Keterlambatan:</span> <strong id="retDenda">Rp 0</strong></div>
                <div class="border-t pt-2 mt-2 flex justify-between text-sm font-bold text-slate-900">
                    <span>Total Akhir Bayar:</span> <span id="retTotal">Rp 0</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Catatan Kondisi Mobil (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Misal: Mobil kembali dalam kondisi baik, bensin penuh" class="w-full border rounded-lg px-3 py-2"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('returnModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-semibold">Selesaikan Pengembalian</button>
            </div>
        </form>
    </div>
</div>

<script>
    const baseReturnsUrl = "{{ url('admin/returns') }}";
    let retData = { rencana: '', sewa: 0, dendaPerHari: 0 };

    function openReturnModal(id, kode, rencana, sewa, dendaPerHari) {
        retData = { rencana, sewa, dendaPerHari };
        document.getElementById('returnForm').action = baseReturnsUrl + "/" + id + "/process";
        document.getElementById('retKode').innerText = kode;
        document.getElementById('retRencana').innerText = rencana;
        document.getElementById('retSewa').innerText = 'Rp ' + sewa.toLocaleString('id-ID');

        const today = new Date().toISOString().split('T')[0];
        document.getElementById('retTglAktual').value = today < rencana ? rencana : today;

        document.getElementById('returnModal').classList.remove('hidden');
        document.getElementById('returnModal').classList.add('flex');
        hitungDendaLive();
    }

    function hitungDendaLive() {
        const rencana = new Date(retData.rencana);
        const aktual = new Date(document.getElementById('retTglAktual').value);
        let telat = Math.floor((aktual - rencana) / (1000 * 60 * 60 * 24));
        if (isNaN(telat) || telat < 0) telat = 0;

        const totalDenda = telat * retData.dendaPerHari;
        const totalBayar = retData.sewa + totalDenda;

        document.getElementById('retTelat').innerText = telat + ' hari';
        document.getElementById('retDenda').innerText = 'Rp ' + totalDenda.toLocaleString('id-ID');
        document.getElementById('retTotal').innerText = 'Rp ' + totalBayar.toLocaleString('id-ID');
    }
</script>
@endsection
