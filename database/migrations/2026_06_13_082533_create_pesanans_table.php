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
Schema::create('pesanans', function (Blueprint $table) {

    $table->id('id_pesanan');

    $table->unsignedBigInteger('id_cust');

    $table->date('tanggal');

    $table->double('total');

    $table->timestamps();

    $table->foreign('id_cust')
          ->references('id_cust')
          ->on('customers');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
