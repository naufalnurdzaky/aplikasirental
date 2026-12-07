@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Laporan Transaksi &amp; Pendapatan</h1>
        <p class="text-sm text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>
    <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg no-print">
        Cetak / Simpan PDF
    </button>
</div>

<!-- Filter -->
<form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6 flex flex-wrap gap-3 items-end no-print text-sm">
    <div>
        <label class="block text-xs font-semibold mb-1">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Status</label>
        <select name="status" class="border rounded-lg px-3 py-2">
            <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua</option>
            <option value="disewa" {{ $status == 'disewa' ? 'selected' : '' }}>Disewa</option>
            <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="batal" {{ $status == 'batal' ? 'selected' : '' }}>Batal</option>
        </select>
    </div>
    <button type="submit" class="bg-blue-600 text-white font-semibold px-5 py-2 rounded-lg">Filter</button>
</form>

<!-- Ringkasan KPI -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs text-slate-500">Total Transaksi Valid</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $summary['total_transaksi'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs text-slate-500">Pendapatan Sewa</div>
        <div class="text-2xl font-bold text-blue-600 mt-1">Rp {{ number_format($summary['total_sewa'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs text-slate-500">Total Denda</div>
        <div class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($summary['total_denda'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="text-xs text-slate-500">Total Keseluruhan</div>
        <div class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</div>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs border-b">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Tanggal Sewa</th>
                <th class="px-4 py-3">Penyewa</th>
                <th class="px-4 py-3">Mobil</th>
                <th class="px-4 py-3">Sewa</th>
                <th class="px-4 py-3">Denda</th>
                <th class="px-4 py-3">Total Bayar</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rentals as $r)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $r->kode_booking }}</td>
                    <td class="px-4 py-3 text-xs">{{ $r->tanggal_sewa->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $r->nama_penyewa }}</td>
                    <td class="px-4 py-3">{{ $r->vehicle->nama_mobil }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($r->total_sewa, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-red-600">Rp {{ number_format($r->total_denda, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 font-bold">Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-xs font-semibold uppercase">{{ $r->status }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-8 text-slate-400">Tidak ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
