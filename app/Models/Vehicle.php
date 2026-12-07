<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mobil',
        'merk',
        'plat_nomor',
        'tahun',
        'kategori',
        'transmisi',
        'kapasitas',
        'harga_per_hari',
        'denda_per_hari',
        'gambar',
        'status',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
