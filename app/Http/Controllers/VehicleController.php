<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::latest()->get();
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_mobil' => 'required|string|max:100',
            'merk' => 'required|string|max:50',
            'plat_nomor' => 'required|string|max:20|unique:vehicles,plat_nomor',
            'tahun' => 'required|integer|min:2000|max:2030',
            'kategori' => 'required|string|max:50',
            'transmisi' => 'required|in:Automatic,Manual',
            'kapasitas' => 'required|integer|min:2|max:20',
            'harga_per_hari' => 'required|integer|min:50000',
            'denda_per_hari' => 'required|integer|min:10000',
            'gambar' => 'nullable|url',
            'status' => 'required|in:tersedia,disewa,perawatan',
        ]);

        Vehicle::create($data);

        return back()->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'nama_mobil' => 'required|string|max:100',
            'merk' => 'required|string|max:50',
            'plat_nomor' => 'required|string|max:20|unique:vehicles,plat_nomor,' . $vehicle->id,
            'tahun' => 'required|integer|min:2000|max:2030',
            'kategori' => 'required|string|max:50',
            'transmisi' => 'required|in:Automatic,Manual',
            'kapasitas' => 'required|integer|min:2|max:20',
            'harga_per_hari' => 'required|integer|min:50000',
            'denda_per_hari' => 'required|integer|min:10000',
            'gambar' => 'nullable|url',
            'status' => 'required|in:tersedia,disewa,perawatan',
        ]);

        $vehicle->update($data);

        return back()->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return back()->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
