@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Data Pemesanan</h1>
        <p class="text-sm text-slate-500">Daftar seluruh transaksi penyewaan kendaraan dari publik maupun admin.</p>
    </div>
    <button onclick="document.getElementById('addRentalModal').classList.remove('hidden'); document.getElementById('addRentalModal').classList.add('flex')" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
        + Catat Pemesanan
    </button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs border-b">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Penyewa</th>
                <th class="px-4 py-3">Kendaraan</th>
                <th class="px-4 py-3">Periode Sewa</th>
                <th class="px-4 py-3">Total Sewa</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rentals as $r)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs font-bold">{{ $r->kode_booking }}</td>
                    <td class="px-4 py-3">
                        <div class="font-semibold">{{ $r->nama_penyewa }}</div>
                        <div class="text-xs text-slate-500">{{ $r->no_hp }} &bull; KTP: {{ $r->no_ktp }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $r->vehicle->nama_mobil }}</div>
                        <div class="text-xs text-slate-500">{{ $r->vehicle->plat_nomor }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        {{ $r->tanggal_sewa->format('d M Y') }} s/d {{ $r->tanggal_kembali_rencana->format('d M Y') }}
                        <span class="block text-slate-500">({{ $r->lama_sewa }} hari)</span>
                    </td>
                    <td class="px-4 py-3 font-semibold">Rp {{ number_format($r->total_sewa, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ $r->status == 'disewa' ? 'bg-amber-100 text-amber-700' : ($r->status == 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700') }}">
                            {{ ucfirst($r->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($r->status == 'disewa')
                            <a href="{{ route('admin.returns.index') }}" class="text-blue-600 hover:underline text-xs font-semibold mr-2">Pengembalian</a>
                            <form action="{{ route('admin.rentals.cancel', $r) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pesanan ini?')">
                                @csrf
                                <button class="text-red-600 hover:underline text-xs font-semibold">Batal</button>
                            </form>
                        @else
                            <span class="text-xs text-slate-400">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-8 text-slate-400">Belum ada pemesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Pemesanan -->
<div id="addRentalModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h3 class="text-lg font-bold">Catat Pemesanan Baru</h3>
            <button onclick="document.getElementById('addRentalModal').classList.add('hidden')" class="text-slate-400 text-xl font-bold">&times;</button>
        </div>
        <form action="{{ route('admin.rentals.store') }}" method="POST" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Pilih Kendaraan (Tersedia)</label>
                <select name="vehicle_id" required class="w-full border rounded-lg px-3 py-2">
                    @foreach($availableVehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->nama_mobil }} ({{ $v->plat_nomor }}) - Rp {{ number_format($v->harga_per_hari, 0, ',', '.') }}/hari</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Penyewa</label>
                    <input type="text" name="nama_penyewa" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">No. HP</label>
                    <input type="text" name="no_hp" required class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">No. KTP</label>
                <input type="text" name="no_ktp" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Alamat</label>
                <textarea name="alamat" rows="2" required class="w-full border rounded-lg px-3 py-2"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Tanggal Sewa</label>
                    <input type="date" name="tanggal_sewa" value="{{ date('Y-m-d') }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Tanggal Kembali Rencana</label>
                    <input type="date" name="tanggal_kembali_rencana" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('addRentalModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
