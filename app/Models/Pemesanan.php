<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemesanan extends Model
{
    protected $fillable = [
        'nama_lengkap', 'no_identitas', 'no_hp', 'kelas_bus_id',
        'tanggal_keberangkatan', 'jumlah_penumpang', 'jumlah_lansia',
        'harga_tiket', 'total', 'potongan', 'total_bayar',
    ];

    protected $casts = [
        'kelas_bus_id' => 'integer',
        'tanggal_keberangkatan' => 'date',
        'jumlah_penumpang' => 'integer',
        'jumlah_lansia' => 'integer',
        'harga_tiket' => 'integer',
        'total' => 'integer',
        'potongan' => 'integer',
        'total_bayar' => 'integer',
    ];

    public function kelasBus(): BelongsTo
    {
        return $this->belongsTo(KelasBus::class);
    }

    public function getTanggalKeberangkatanIndoAttribute(): ?string
    {
        return $this->tanggal_keberangkatan?->format('d/m/Y');
    }
}
