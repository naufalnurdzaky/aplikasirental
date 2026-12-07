<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_booking',
        'vehicle_id',
        'nama_penyewa',
        'no_hp',
        'no_ktp',
        'alamat',
        'tanggal_sewa',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'lama_sewa',
        'total_sewa',
        'hari_terlambat',
        'total_denda',
        'total_bayar',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
