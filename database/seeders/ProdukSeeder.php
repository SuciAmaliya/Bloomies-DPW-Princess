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
                'nama_produk' => 'Buket Matahari',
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
            [
                'nama_produk' => 'Buket Lavender',
                'jenis_buket' => 'Lavender',
                'harga'       => 200000,
                'stok'        => 9,
                'keterangan'  => 'Buket bunga lavender dengan nuansa ungu lembut.',
                'gambar'      => 'BungaLavender.jpg',
            ],
            [
                'nama_produk' => 'Velvet Petal Mix',
                'jenis_buket' => 'Mix',
                'harga'       => 260000,
                'stok'        => 4,
                'keterangan'  => 'Bungan Mix Peony, lisianthus, mawar spray, dan statice. Tampilan mekar penuh yang tetap ringan, cocok buat anniversary atau ucapan selamat.',
                'gambar'      => 'VelvetPetalMix.jpg',
            ],
        ];

        foreach ($items as $item) {
            Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }
    }
}