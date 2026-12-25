# Bloomies-DPW-Princess

Website Bloomies (Princess Florist) — Sistem Penjualan Buket Bunga Berbasis Web untuk Florist UMKM.
Proyek UAS DPW - Kelompok Princess.

## Pembagian Tugas & Branch

- Dwi Sekar Andini (1402025018) — Branch: `sekar-pesanan`
  - Beranda/Dashboard
  - Form Input Transaksi (`trs_pesanan`) & Riwayat Transaksi (tanpa Edit/Hapus)
  - Logika cek & potong stok, diskon 10% (min. 5 buket), `catatan_request` opsional
  - Layout navigasi utama & merge ke `main`

- Delphia Oktaviani (1402025014) — Branch: `delphia-pelanggan`
  - Daftar Pelanggan (`mst_pelanggan` + aksi Hapus)
  - Form Tambah & Edit Pelanggan
  - Validasi input & rapihin styling Bootstrap

- Suci Amaliya (1402025058) — Branch: `suci-produk`
  - Daftar/Katalog Produk (`mst_produk` + aksi Hapus)
  - Form Tambah & Edit Produk
  - 4 foto buket statis di `public/images/` & data dummy

## Database
- Nama database: `db_princess_bloomies` (menggunakan Laravel Migration: `mst_pelanggan`, `mst_produk`, `trs_pesanan`).