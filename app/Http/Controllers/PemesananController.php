<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KelasBus;
use App\Models\Pemesanan;
use Carbon\Carbon;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with('kelasBus')->orderByDesc('created_at')->paginate(10);
        $kelasOptions = KelasBus::orderBy('harga_tiket')->get();
        return view('pemesanan.index', compact('pemesanans', 'kelasOptions'));
    }

    public function create()
    {
        $kelasOptions = KelasBus::orderBy('harga_tiket')->get();
        return view('pemesanan.create', compact('kelasOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string'],
            'no_identitas' => ['required', 'digits:16'],
            'no_hp' => ['required', 'regex:/^[0-9]{9,15}$/'],
            'kelas_bus_id' => ['required', 'exists:kelas_buses,id'],
            'tanggal_keberangkatan' => ['required', 'date_format:d/m/Y'],
            'jumlah_penumpang' => ['required', 'integer', 'between:1,5'],
            'jumlah_lansia' => ['required', 'integer', 'min:0', 'lte:jumlah_penumpang'],
        ]);

        $kelas = KelasBus::findOrFail($validated['kelas_bus_id']);
        $harga = (int) $kelas->harga_tiket;

        $penumpang = (int) $validated['jumlah_penumpang'];
        $lansia = (int) $validated['jumlah_lansia'];

        $total = $penumpang * $harga;
        $potongan = (int) round($lansia * (0.10 * $harga));
        $totalBayar = $total - $potongan;

        $tanggal = Carbon::createFromFormat('d/m/Y', $validated['tanggal_keberangkatan'])->format('Y-m-d');

        $pemesanan = Pemesanan::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_identitas' => $validated['no_identitas'],
            'no_hp' => $validated['no_hp'],
            'kelas_bus_id' => $kelas->id,
            'tanggal_keberangkatan' => $tanggal,
            'jumlah_penumpang' => $penumpang,
            'jumlah_lansia' => $lansia,
            'harga_tiket' => $harga,
            'total' => $total,
            'potongan' => $potongan,
            'total_bayar' => $totalBayar,
        ]);

        return redirect('/pemesanans/' . $pemesanan->id)
            ->with('success', 'Pemesanan berhasil dibuat.');
    }

    public function show(string $id)
    {
        $pemesanan = Pemesanan::with('kelasBus')->findOrFail($id);
        return view('pemesanan.show', compact('pemesanan'));
    }
}
