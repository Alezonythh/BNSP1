@extends('layouts.app')

@section('content')
  <style>
    @media print {
      nav, footer, .no-print { display: none !important; }
      body { background: #fff !important; }
      .print-container { padding: 0 !important; }
    }
  </style>

    <div class="print-container max-w-3xl mx-auto">
    <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-xl font-semibold text-slate-800 dark:text-slate-100">AKAP Ticketing</div>
          <div class="text-slate-500 text-sm">Tiket Bus Bogor–Bandung</div>
        </div>
        <div class="text-right">
          <div class="text-sm text-slate-500 dark:text-slate-400">Nomor Pemesanan</div>
          <div class="font-semibold text-slate-800 dark:text-slate-100">#{{ $pemesanan->id }}</div>
        </div>
      </div>

      <hr class="my-5">

      <div class="grid md:grid-cols-2 gap-6">
        <div>
          <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-2">Informasi Pemesan</h3>
          <dl class="text-sm space-y-1">
            <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">Nama</dt><dd class="font-medium">{{ $pemesanan->nama_lengkap }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">KTP</dt><dd class="font-medium">{{ $pemesanan->no_identitas }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">No. HP</dt><dd class="font-medium">{{ $pemesanan->no_hp }}</dd></div>
          </dl>
        </div>
        <div>
          <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-2">Rincian Perjalanan</h3>
          <dl class="text-sm space-y-1">
            <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">Kelas</dt><dd class="font-medium">{{ $pemesanan->kelasBus->nama ?? '-' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">Tanggal Berangkat</dt><dd class="font-medium">{{ $pemesanan->tanggal_keberangkatan_indo ?? optional($pemesanan->tanggal_keberangkatan)->format('d/m/Y') }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">Penumpang/Lansia</dt><dd class="font-medium">{{ $pemesanan->jumlah_penumpang }} / {{ $pemesanan->jumlah_lansia }}</dd></div>
          </dl>
        </div>
      </div>

      <div class="mt-6 rounded-2xl ring-1 ring-slate-200 dark:ring-slate-700 p-4">
        <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-2">Rincian Biaya</h3>
        <div class="grid sm:grid-cols-4 gap-4 text-sm">
          <div class="dark:text-slate-300">Harga: <span class="font-medium dark:text-slate-100">{{ format_rupiah($pemesanan->harga_tiket) }}</span></div>
          <div class="dark:text-slate-300">Total: <span class="font-medium dark:text-slate-100">{{ format_rupiah($pemesanan->total) }}</span></div>
          <div class="dark:text-slate-300">Potongan: <span class="font-medium dark:text-slate-100">{{ format_rupiah($pemesanan->potongan) }}</span></div>
          <div class="font-semibold dark:text-slate-100">Total Bayar: <span>{{ format_rupiah($pemesanan->total_bayar) }}</span></div>
        </div>
      </div>

      <div class="mt-6 flex gap-2 no-print">
        <button onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 active:scale-[0.99] transition dark:bg-pink-600 dark:text-white dark:ring-pink-700/40 dark:hover:bg-pink-500">Cetak</button>
        <a href="/pemesanans" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 active:scale-[0.99] transition dark:bg-pink-600 dark:text-white dark:ring-pink-700/40 dark:hover:bg-pink-500">Kembali ke Rekap</a>
      </div>
    </div>
  </div>
@endsection
