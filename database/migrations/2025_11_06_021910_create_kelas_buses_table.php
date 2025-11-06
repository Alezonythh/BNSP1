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
        Schema::create('kelas_buses', function (Blueprint $table) {
            $table->id();
            $table->enum('nama', ['Ekonomi', 'Bisnis', 'Eksekutif']);
            $table->integer('harga_tiket');
            $table->string('url_foto')->nullable();
            $table->string('url_video_youtube')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas_buses');
    }
};
