<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KelasBus;

class KelasBusController extends Controller
{
    public function index()
    {
        $kelas = KelasBus::orderBy('harga_tiket')->get();
        return view('kelas.index', compact('kelas'));
    }
}
