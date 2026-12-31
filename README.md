# Bloomies

Website Bloomies — Sistem Penjualan Buket Bunga Berbasis Web untuk Florist UMKM (Admin & User).
Proyek UAS DPW - Kelompok Princess.

## Pembagian Tugas & Branch

- Dwi Sekar Andini (1402025018) — Branch: `sekar-pesanan`
  - Migration tambahan (`role` & `user_id`), seeder akun Admin, dan Auth (Login, Register, Logout untuk Admin & User)
  - Layout navigasi dinamis (`layouts/app.blade.php`) & Dashboard Admin (`beranda.blade.php`)
  - Form Input Transaksi Admin & Form Pesan Buket User (`trs_pesanan`)
  - Logika cek & potong stok, diskon 10% (min. 5 buket), `catatan_request` opsional, dan merge ke `main`

- Delphia Oktaviani (1402025014) — Branch: `delphia-pelanggan`
  - CRUD Pelanggan Admin (`mst_pelanggan` + validasi input)
  - Halaman Profil Saya untuk User (ubah data diri sendiri)
  - Halaman Riwayat Transaksi (Admin semua pesanan, User pesanan sendiri, filter pencarian, tanpa Edit/Hapus)
  - Halaman Detail/Struk Pesanan (rincian transaksi, diskon, dan catatan request)

- Suci Amaliya (1402025058) — Branch: `suci-produk`
  - CRUD Produk Admin (`mst_produk` + validasi input, `keterangan`, & penanda stok menipis)
  - Foto buket statis di `public/images/` & Seeder data dummy produk (termasuk `keterangan`)
  - Halaman Katalog Produk User/Tamu (pencarian nama buket & filter stok tersedia)
  - Halaman Detail Buket (info lengkap produk + tombol Pesan)

## Database
- Nama database: `db_princess_bloomies` (menggunakan Laravel Migration: `users`, `mst_pelanggan`, `mst_produk` termasuk kolom `keterangan`, `trs_pesanan`).