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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('ktp', 16);
            $table->string('no_hp', 20);
            $table->string('kelas');
            $table->date('tanggal');
            $table->unsignedInteger('jml_penumpang');
            $table->unsignedInteger('jml_lansia');
            $table->unsignedBigInteger('harga');
            $table->unsignedBigInteger('total');
            $table->unsignedBigInteger('potongan');
            $table->unsignedBigInteger('total_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
