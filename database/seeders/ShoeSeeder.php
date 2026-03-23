<?php

namespace Database\Seeders;

use App\Models\Shoe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShoeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Shoe::create([
            'nama_sepatu' => 'Adidas Samba',
            'nama_brand' => 'Adidas',
            'warna' => 'Black White',
            'harga' => 10000000,
            'stok' => 10,
            'nama_pembeli' => 'Arzu Septa',
            'pesan_pembeli' => 'Sepatu Original'
        ]);

        Shoe::create([
            'nama_sepatu' => 'Onitsuka Tiger',
            'nama_brand' => 'Asics',
            'warna' => 'Red Velver',
            'harga' => 15000000,
            'stok' => 10, 
            'nama_pembeli' => 'Muhammad Faiz',
            'pesan_pembeli' => 'Sepatu Original'
        ]);

        Shoe::create([
            'nama_sepatu' => 'Nike Running',
            'nama_brand' => 'Nike',
            'warna' => 'Blue Sky',
            'harga' => 20000000,
            'stok' => 10,
            'nama_pembeli' => 'Eric Adi',
            'pesan_pembeli' => 'Sepatu Original'
        ]);
    }
}
