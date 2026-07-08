<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Perbaikan: migration add_id_owner_and_id_pegawai_to_produks_table
     * sebelumnya kosong (tidak benar-benar menambahkan kolom apa pun),
     * sehingga kolom id_owner tidak pernah benar-benar dibuat di database.
     * Migration ini menambahkannya, lengkap dengan foreign key ke owners.
     */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            if (!Schema::hasColumn('produks', 'id_owner')) {
                $table->unsignedBigInteger('id_owner')->nullable()->after('id_produk');

                $table->foreign('id_owner')
                      ->references('id_owner')
                      ->on('owners')
                      ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            if (Schema::hasColumn('produks', 'id_owner')) {
                $table->dropForeign(['id_owner']);
                $table->dropColumn('id_owner');
            }
        });
    }
};