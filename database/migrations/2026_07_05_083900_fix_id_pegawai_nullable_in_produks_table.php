<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Perbaikan: kolom id_pegawai di tabel produks pada database yang sudah
     * terlanjur dibuat sebelumnya masih NOT NULL tanpa default, padahal
     * migration create_produks_table sudah mendefinisikannya sebagai
     * nullable(). Migration ini menyamakan skema database dengan definisi
     * migration terbaru tanpa perlu menghapus data yang sudah ada.
     */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pegawai')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pegawai')->nullable(false)->change();
        });
    }
};