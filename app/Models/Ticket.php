<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'nama', 'ktp', 'no_hp', 'kelas', 'tanggal',
        'jml_penumpang', 'jml_lansia', 'harga', 'total', 'potongan', 'total_bayar'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
