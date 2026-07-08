<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('produks', function (Blueprint $table) {
    $table->id('id_produk');

    // Nullable karena produk bisa ditambahkan oleh owner ATAU pegawai (hanya salah satu yang terisi)
    $table->unsignedBigInteger('id_owner')->nullable();
    $table->unsignedBigInteger('id_pegawai')->nullable();
    $table->unsignedBigInteger('id_kategori');

    $table->string('nama_produk');
    $table->double('harga');
    $table->text('deskripsi');
    $table->string('gambar_produk');

    $table->timestamps();

    $table->foreign('id_owner')
          ->references('id_owner')
          ->on('owners')
          ->nullOnDelete();

    $table->foreign('id_pegawai')
          ->references('id_pegawai')
          ->on('pegawais')
          ->nullOnDelete();

    $table->foreign('id_kategori')
          ->references('id_kategori')
          ->on('kategoris');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
