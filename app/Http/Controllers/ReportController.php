<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));
        $status = $request->input('status', 'semua');

        $query = Rental::with('vehicle')
            ->whereBetween('tanggal_sewa', [$startDate, $endDate]);

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $rentals = $query->latest()->get();

        $validRentals = $rentals->where('status', '!=', 'batal');
        $summary = [
            'total_transaksi' => $validRentals->count(),
            'total_sewa' => $validRentals->sum('total_sewa'),
            'total_denda' => $validRentals->sum('total_denda'),
            'total_pendapatan' => $validRentals->sum('total_bayar'),
        ];

        return view('admin.reports.index', compact('rentals', 'summary', 'startDate', 'endDate', 'status'));
    }
}
