<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelasBus extends Model
{
    protected $fillable = [
        'nama', 'harga_tiket', 'url_foto', 'url_video_youtube',
    ];

    protected $casts = [
        'harga_tiket' => 'integer',
    ];

    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }
}
