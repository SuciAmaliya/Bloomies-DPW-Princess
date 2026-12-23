<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trs_pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_pelanggan')
                ->constrained('mst_pelanggan', 'id_pelanggan')
                ->onDelete('cascade');
            $table->foreignId('id_produk')
                ->constrained('mst_produk', 'id_produk')
                ->onDelete('cascade');
            $table->date('tanggal_pesanan');
            $table->integer('jumlah_beli');
            $table->integer('total_harga');
            $table->integer('diskon')->default(0);
            $table->integer('total_bayar');
            $table->text('catatan_request')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trs_pesanan');
    }
};