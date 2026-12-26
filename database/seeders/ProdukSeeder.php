<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_produk' => 'Buket Lily Pink',
                'jenis_buket' => 'Lily',
                'harga'       => 165000,
                'stok'        => 8,
                'gambar'      => 'BungaLily.jpg',
            ],
            [
                'nama_produk' => 'Buket Matahari Ceria',
                'jenis_buket' => 'Matahari',
                'harga'       => 135000,
                'stok'        => 4,
                'gambar'      => 'BungaMatahari.jpg',
            ],
            [
                'nama_produk' => 'Buket Mawar Merah',
                'jenis_buket' => 'Mawar',
                'harga'       => 150000,
                'stok'        => 10,
                'gambar'      => 'BungaMawar.jpg',
            ],
            [
                'nama_produk' => 'Buket Tulip Biru',
                'jenis_buket' => 'Tulip',
                'harga'       => 185000,
                'stok'        => 3,
                'gambar'      => 'BungaTulip.jpg',
            ],
        ];

        foreach ($items as $item) {
            Produk::firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }
    }
}