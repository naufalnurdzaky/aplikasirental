<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Default
        User::firstOrCreate(
            ['email' => 'admin@palrent.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        $vehicles = [
            [
                'nama_mobil' => 'Toyota Avanza Veloz',
                'merk' => 'Toyota',
                'plat_nomor' => 'B 1421 JKT',
                'tahun' => 2024,
                'kategori' => 'MPV',
                'transmisi' => 'Automatic',
                'kapasitas' => 7,
                'harga_per_hari' => 450000,
                'denda_per_hari' => 100000,
                'gambar' => 'https://commons.wikimedia.org/wiki/Special:FilePath/2021_Toyota_Veloz_1.5_Q_(Indonesia)_front_view.jpg?width=800',
                'status' => 'tersedia',
            ],
            [
                'nama_mobil' => 'Toyota Kijang Innova Zenix',
                'merk' => 'Toyota',
                'plat_nomor' => 'B 2890 JKT',
                'tahun' => 2024,
                'kategori' => 'MPV',
                'transmisi' => 'Automatic',
                'kapasitas' => 7,
                'harga_per_hari' => 750000,
                'denda_per_hari' => 150000,
                'gambar' => 'https://commons.wikimedia.org/wiki/Special:FilePath/2023_Toyota_Kijang_Innova_Zenix_2.0_Q_Hybrid_Modellista_(front),_West_Surabaya.jpg?width=800',
                'status' => 'tersedia',
            ],
            [
                'nama_mobil' => 'Honda Brio RS',
                'merk' => 'Honda',
                'plat_nomor' => 'B 1902 SBY',
                'tahun' => 2023,
                'kategori' => 'City Car',
                'transmisi' => 'Automatic',
                'kapasitas' => 5,
                'harga_per_hari' => 350000,
                'denda_per_hari' => 75000,
                'gambar' => 'https://commons.wikimedia.org/wiki/Special:FilePath/2023_Honda_Brio_RS_(Indonesia)_front_view.jpg?width=800',
                'status' => 'tersedia',
            ],
            [
                'nama_mobil' => 'Mitsubishi Xpander Ultimate',
                'merk' => 'Mitsubishi',
                'plat_nomor' => 'B 2110 TGR',
                'tahun' => 2024,
                'kategori' => 'MPV',
                'transmisi' => 'Automatic',
                'kapasitas' => 7,
                'harga_per_hari' => 500000,
                'denda_per_hari' => 100000,
                'gambar' => 'https://commons.wikimedia.org/wiki/Special:FilePath/2022_Mitsubishi_Xpander_1.5_GLS_in_Blade_Silver_Metallic,_06-23-2024.jpg?width=800',
                'status' => 'tersedia',
            ],
            [
                'nama_mobil' => 'Toyota Fortuner VRZ',
                'merk' => 'Toyota',
                'plat_nomor' => 'B 8821 JKT',
                'tahun' => 2024,
                'kategori' => 'SUV',
                'transmisi' => 'Automatic',
                'kapasitas' => 7,
                'harga_per_hari' => 1100000,
                'denda_per_hari' => 250000,
                'gambar' => 'https://commons.wikimedia.org/wiki/Special:FilePath/2022_Toyota_Fortuner_2.8_VRZ_GR_Sport_4x2_GUN166R_(20220428).jpg?width=800',
                'status' => 'tersedia',
            ],
            [
                'nama_mobil' => 'Toyota Alphard Transformer',
                'merk' => 'Toyota',
                'plat_nomor' => 'B 1001 VIP',
                'tahun' => 2024,
                'kategori' => 'Luxury',
                'transmisi' => 'Automatic',
                'kapasitas' => 7,
                'harga_per_hari' => 2200000,
                'denda_per_hari' => 500000,
                'gambar' => 'https://commons.wikimedia.org/wiki/Special:FilePath/2019_Toyota_Alphard_(AH30_facelift)_2.5_G,_Batu_City.jpg?width=800',
                'status' => 'tersedia',
            ],
        ];

        foreach ($vehicles as $v) {
            $vehicle = Vehicle::where('plat_nomor', $v['plat_nomor'])->first();
            if ($vehicle) {
                $vehicle->update(['gambar' => $v['gambar']]);
            } else {
                Vehicle::create($v);
            }
        }
    }
}
