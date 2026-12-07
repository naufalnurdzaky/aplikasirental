<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with('vehicle')->latest()->get();
        $availableVehicles = Vehicle::where('status', 'tersedia')->get();

        return view('admin.rentals.index', compact('rentals', 'availableVehicles'));
    }

    public function store(Request $request)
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
            return back()->with('error', 'Kendaraan sedang tidak tersedia.');
        }

        $tglSewa = Carbon::parse($request->tanggal_sewa)->startOfDay();
        $tglKembali = Carbon::parse($request->tanggal_kembali_rencana)->startOfDay();
        $lamaSewa = max(1, $tglSewa->diffInDays($tglKembali));
        $totalSewa = $lamaSewa * $vehicle->harga_per_hari;

        Rental::create([
            'kode_booking' => 'RNT-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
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

        return back()->with('success', 'Pemesanan baru berhasil dicatat.');
    }

    public function cancel(Rental $rental)
    {
        if ($rental->status === 'disewa') {
            $rental->update(['status' => 'batal']);
            $rental->vehicle->update(['status' => 'tersedia']);
        }

        return back()->with('success', 'Pemesanan dibatalkan dan status kendaraan kembali tersedia.');
    }

    public function returnsIndex()
    {
        $activeRentals = Rental::with('vehicle')
            ->where('status', 'disewa')
            ->orderBy('tanggal_kembali_rencana', 'asc')
            ->get();

        $completedRentals = Rental::with('vehicle')
            ->where('status', 'selesai')
            ->latest('tanggal_kembali_aktual')
            ->take(10)
            ->get();

        return view('admin.returns.index', compact('activeRentals', 'completedRentals'));
    }

    public function processReturn(Request $request, Rental $rental)
    {
        $request->validate([
            'tanggal_kembali_aktual' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        $tglRencana = Carbon::parse($rental->tanggal_kembali_rencana)->startOfDay();
        $tglAktual = Carbon::parse($request->tanggal_kembali_aktual)->startOfDay();

        $hariTerlambat = 0;
        if ($tglAktual->gt($tglRencana)) {
            $hariTerlambat = $tglRencana->diffInDays($tglAktual);
        }

        $totalDenda = $hariTerlambat * $rental->vehicle->denda_per_hari;
        $totalBayar = $rental->total_sewa + $totalDenda;

        $rental->update([
            'tanggal_kembali_aktual' => $tglAktual,
            'hari_terlambat' => $hariTerlambat,
            'total_denda' => $totalDenda,
            'total_bayar' => $totalBayar,
            'status' => 'selesai',
            'catatan' => $request->catatan,
        ]);

        $rental->vehicle->update(['status' => 'tersedia']);

        $pesan = $hariTerlambat > 0
            ? "Pengembalian selesai! Terlambat {$hariTerlambat} hari. Denda: Rp " . number_format($totalDenda, 0, ',', '.') . " | Total Bayar: Rp " . number_format($totalBayar, 0, ',', '.')
            : "Pengembalian selesai tepat waktu (tanpa denda). Total Bayar: Rp " . number_format($totalBayar, 0, ',', '.');

        return back()->with('success', $pesan);
    }
}
