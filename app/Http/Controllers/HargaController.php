<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KelasBus;

class HargaController extends Controller
{
    public function index()
    {
        $kelas = KelasBus::orderBy('harga_tiket')->get();
        return view('harga.index', compact('kelas'));
    }
}
