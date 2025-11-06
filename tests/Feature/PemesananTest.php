<?php

use App\Models\KelasBus;
use App\Models\Pemesanan;

it('Input valid redirect ke show dan tersimpan dengan perhitungan benar', function () {
    $kelas = KelasBus::create([
        'nama' => 'Eksekutif',
        'harga_tiket' => 200000,
        'url_foto' => null,
        'url_video_youtube' => 'dQw4w9WgXcQ',
    ]);

    $payload = [
        'nama_lengkap' => 'Budi',
        'no_identitas' => str_repeat('1', 16),
        'no_hp' => '08123456789',
        'kelas_bus_id' => $kelas->id,
        'tanggal_keberangkatan' => '01/12/2025',
        'jumlah_penumpang' => 5,
        'jumlah_lansia' => 1,
    ];

    $resp = $this->post('/pesan', $payload);

    $this->assertDatabaseCount('pemesanans', 1);
    $p = Pemesanan::first();

    $resp->assertRedirect('/pemesanans/' . $p->id);

    expect($p->harga_tiket)->toBe(200000)
        ->and($p->total)->toBe(1000000)
        ->and($p->potongan)->toBe(20000)
        ->and($p->total_bayar)->toBe(980000)
        ->and($p->tanggal_keberangkatan->format('d/m/Y'))->toBe('01/12/2025');
});

it('Gagal jika KTP bukan 16 digit', function () {
    $kelas = KelasBus::create([
        'nama' => 'Ekonomi',
        'harga_tiket' => 100000,
    ]);

    $resp = $this->from('/pesan')->post('/pesan', [
        'nama_lengkap' => 'Siti',
        'no_identitas' => '12345',
        'no_hp' => '0812345678',
        'kelas_bus_id' => $kelas->id,
        'tanggal_keberangkatan' => '10/10/2025',
        'jumlah_penumpang' => 1,
        'jumlah_lansia' => 0,
    ]);

    $resp->assertSessionHasErrors('no_identitas');
    $this->assertDatabaseCount('pemesanans', 0);
});

it('Gagal jika tanggal salah format', function () {
    $kelas = KelasBus::create([
        'nama' => 'Bisnis',
        'harga_tiket' => 150000,
    ]);

    $resp = $this->from('/pesan')->post('/pesan', [
        'nama_lengkap' => 'Andi',
        'no_identitas' => str_repeat('2', 16),
        'no_hp' => '0812345678',
        'kelas_bus_id' => $kelas->id,
        'tanggal_keberangkatan' => '2025-10-10', // salah format
        'jumlah_penumpang' => 2,
        'jumlah_lansia' => 0,
    ]);

    $resp->assertSessionHasErrors('tanggal_keberangkatan');
    $this->assertDatabaseCount('pemesanans', 0);
});

it('Gagal jika jumlah penumpang > 5', function () {
    $kelas = KelasBus::create([
        'nama' => 'Ekonomi',
        'harga_tiket' => 100000,
    ]);

    $resp = $this->from('/pesan')->post('/pesan', [
        'nama_lengkap' => 'Rina',
        'no_identitas' => str_repeat('3', 16),
        'no_hp' => '0812345678',
        'kelas_bus_id' => $kelas->id,
        'tanggal_keberangkatan' => '10/10/2025',
        'jumlah_penumpang' => 6,
        'jumlah_lansia' => 0,
    ]);

    $resp->assertSessionHasErrors('jumlah_penumpang');
    $this->assertDatabaseCount('pemesanans', 0);
});

