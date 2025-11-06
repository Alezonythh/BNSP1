<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KelasBus;

class KelasBusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Ekonomi',
                'harga_tiket' => 100000,
                'url_foto' => 'https://via.placeholder.com/640x360?text=Ekonomi',
                'url_video_youtube' => 'dQw4w9WgXcQ',
            ],
            [
                'nama' => 'Bisnis',
                'harga_tiket' => 150000,
                'url_foto' => 'https://via.placeholder.com/640x360?text=Bisnis',
                'url_video_youtube' => '9bZkp7q19f0',
            ],
            [
                'nama' => 'Eksekutif',
                'harga_tiket' => 200000,
                'url_foto' => 'https://via.placeholder.com/640x360?text=Eksekutif',
                'url_video_youtube' => '3JZ_D3ELwOQ',
            ],
        ];

        foreach ($data as $item) {
            KelasBus::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
