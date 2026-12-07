<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('transmisi')) {
            $query->where('transmisi', $request->transmisi);
        }
        if ($request->filled('cari')) {
            $query->where('nama_mobil', 'like', '%' . $request->cari . '%');
        }

        $vehicles = $query->orderByRaw("FIELD(status, 'tersedia', 'disewa', 'perawatan')")->get();
        $kategoris = Vehicle::select('kategori')->distinct()->pluck('kategori');

        return view('home', compact('vehicles', 'kategoris'));
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'nama_penyewa' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'no_ktp' => 'required|string|max:30',
            'alamat' => 'required|string',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_sewa',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        if ($vehicle->status !== 'tersedia') {
            return back()->with('error', 'Maaf, kendaraan ini sedang tidak tersedia.');
        }

        $tglSewa = Carbon::parse($request->tanggal_sewa)->startOfDay();
        $tglKembali = Carbon::parse($request->tanggal_kembali_rencana)->startOfDay();
        $lamaSewa = max(1, $tglSewa->diffInDays($tglKembali));
        $totalSewa = $lamaSewa * $vehicle->harga_per_hari;

        $kodeBooking = 'RNT-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        Rental::create([
            'kode_booking' => $kodeBooking,
            'vehicle_id' => $vehicle->id,
            'nama_penyewa' => $request->nama_penyewa,
            'no_hp' => $request->no_hp,
            'no_ktp' => $request->no_ktp,
            'alamat' => $request->alamat,
            'tanggal_sewa' => $tglSewa,
            'tanggal_kembali_rencana' => $tglKembali,
            'lama_sewa' => $lamaSewa,
            'total_sewa' => $totalSewa,
            'total_bayar' => $totalSewa,
            'status' => 'disewa',
        ]);

        $vehicle->update(['status' => 'disewa']);

        return redirect()->route('home')->with('success', "Pemesanan berhasil! Kode Booking Anda: {$kodeBooking}. Total biaya sewa: Rp " . number_format($totalSewa, 0, ',', '.'));
    }
}
