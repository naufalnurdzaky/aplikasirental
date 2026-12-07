@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Data Kendaraan</h1>
        <p class="text-sm text-slate-500">Kelola armada mobil, tarif sewa, dan tarif denda keterlambatan.</p>
    </div>
    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
        + Tambah Kendaraan
    </button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs border-b">
            <tr>
                <th class="px-4 py-3">Mobil</th>
                <th class="px-4 py-3">Plat Nomor</th>
                <th class="px-4 py-3">Spek</th>
                <th class="px-4 py-3">Harga / Hari</th>
                <th class="px-4 py-3">Denda / Hari</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($vehicles as $v)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-semibold text-slate-900">
                        {{ $v->nama_mobil }}
                        <span class="block text-xs font-normal text-slate-500">{{ $v->merk }} &bull; {{ $v->kategori }} ({{ $v->tahun }})</span>
                    </td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $v->plat_nomor }}</td>
                    <td class="px-4 py-3 text-xs">{{ $v->transmisi }}, {{ $v->kapasitas }} Kursi</td>
                    <td class="px-4 py-3 font-semibold text-blue-700">Rp {{ number_format($v->harga_per_hari, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-red-600 font-medium">Rp {{ number_format($v->denda_per_hari, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ $v->status == 'tersedia' ? 'bg-emerald-100 text-emerald-700' : ($v->status == 'disewa' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700') }}">
                            {{ ucfirst($v->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <button onclick='openEditModal(@json($v))' class="text-blue-600 hover:underline text-xs font-semibold">Edit</button>
                        <form action="{{ route('admin.vehicles.destroy', $v) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah / Edit Kendaraan -->
<div id="vehicleModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h3 id="modalTitle" class="text-lg font-bold">Tambah Kendaraan</h3>
            <button onclick="closeVehicleModal()" class="text-slate-400 text-xl font-bold">&times;</button>
        </div>
        <form id="vehicleForm" method="POST" action="{{ route('admin.vehicles.store') }}" class="space-y-3 text-sm">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Mobil</label>
                    <input type="text" name="nama_mobil" id="f_nama" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Merk</label>
                    <input type="text" name="merk" id="f_merk" required class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Plat Nomor</label>
                    <input type="text" name="plat_nomor" id="f_plat" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Tahun</label>
                    <input type="number" name="tahun" id="f_tahun" value="2024" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Kategori</label>
                    <select name="kategori" id="f_kategori" class="w-full border rounded-lg px-3 py-2">
                        <option value="MPV">MPV</option>
                        <option value="SUV">SUV</option>
                        <option value="City Car">City Car</option>
                        <option value="Luxury">Luxury</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Transmisi</label>
                    <select name="transmisi" id="f_transmisi" class="w-full border rounded-lg px-3 py-2">
                        <option value="Automatic">Automatic</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Kapasitas</label>
                    <input type="number" name="kapasitas" id="f_kapasitas" value="7" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Status</label>
                    <select name="status" id="f_status" class="w-full border rounded-lg px-3 py-2">
                        <option value="tersedia">Tersedia</option>
                        <option value="disewa">Disewa</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Harga Sewa / Hari (Rp)</label>
                    <input type="number" name="harga_per_hari" id="f_harga" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Denda Telat / Hari (Rp)</label>
                    <input type="number" name="denda_per_hari" id="f_denda" required class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">URL Gambar (Opsional)</label>
                <input type="url" name="gambar" id="f_gambar" placeholder="https://..." class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeVehicleModal()" class="px-4 py-2 border rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const baseVehiclesUrl = "{{ url('admin/vehicles') }}";

    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Kendaraan';
        document.getElementById('vehicleForm').action = "{{ route('admin.vehicles.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('vehicleForm').reset();
        document.getElementById('vehicleModal').classList.remove('hidden');
        document.getElementById('vehicleModal').classList.add('flex');
    }

    function openEditModal(v) {
        document.getElementById('modalTitle').innerText = 'Edit Kendaraan';
        document.getElementById('vehicleForm').action = baseVehiclesUrl + "/" + v.id;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('f_nama').value = v.nama_mobil;
        document.getElementById('f_merk').value = v.merk;
        document.getElementById('f_plat').value = v.plat_nomor;
        document.getElementById('f_tahun').value = v.tahun;
        document.getElementById('f_kategori').value = v.kategori;
        document.getElementById('f_transmisi').value = v.transmisi;
        document.getElementById('f_kapasitas').value = v.kapasitas;
        document.getElementById('f_harga').value = v.harga_per_hari;
        document.getElementById('f_denda').value = v.denda_per_hari;
        document.getElementById('f_gambar').value = v.gambar || '';
        document.getElementById('f_status').value = v.status;
        document.getElementById('vehicleModal').classList.remove('hidden');
        document.getElementById('vehicleModal').classList.add('flex');
    }

    function closeVehicleModal() {
        document.getElementById('vehicleModal').classList.add('hidden');
        document.getElementById('vehicleModal').classList.remove('flex');
    }
</script>
@endsection
