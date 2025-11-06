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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('no_identitas', 16);
            $table->string('no_hp');
            $table->foreignId('kelas_bus_id')->constrained('kelas_buses')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('tanggal_keberangkatan');
            $table->tinyInteger('jumlah_penumpang');
            $table->tinyInteger('jumlah_lansia');
            $table->integer('harga_tiket'); // snapshot
            $table->integer('total');
            $table->integer('potongan');
            $table->integer('total_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
