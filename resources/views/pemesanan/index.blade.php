@extends('layouts.app')

@section('content')
  <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-800 dark:text-slate-100 mb-4">Rekap Pemesanan</h2>

  <form action="" method="GET" class="mb-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
    <x-select name="kelas" label="Kelas Bus">
      <option value="">Semua Kelas</option>
      @foreach(($kelasOptions ?? []) as $k)
        @php
          $kid = $k->id ?? ($k['id'] ?? null);
          $knm = $k->nama ?? ($k['nama'] ?? '');
        @endphp
        <option value="{{ $kid }}" @selected(request('kelas')==$kid)>{{ $knm }}</option>
      @endforeach
    </x-select>
    <x-input name="mulai" label="Mulai (dd/mm/yyyy)" value="{{ request('mulai') }}" />
    <x-input name="selesai" label="Selesai (dd/mm/yyyy)" value="{{ request('selesai') }}" />
  </form>

  <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-200">
        <tr>
          <th class="px-4 py-3 text-left font-semibold">Waktu</th>
          <th class="px-4 py-3 text-left font-semibold">Nama</th>
          <th class="px-4 py-3 text-left font-semibold">Kelas</th>
          <th class="px-4 py-3 text-left font-semibold">Jml</th>
          <th class="px-4 py-3 text-left font-semibold">Lansia</th>
          <th class="px-4 py-3 text-left font-semibold">Harga</th>
          <th class="px-4 py-3 text-left font-semibold">Total</th>
          <th class="px-4 py-3 text-left font-semibold">Potongan</th>
          <th class="px-4 py-3 text-left font-semibold">Total Bayar</th>
          <th class="px-4 py-3 text-left font-semibold">Tanggal Berangkat</th>
          <th class="px-4 py-3 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @php $sum = 0; @endphp
        @forelse(($pemesanans ?? []) as $p)
          @php $sum += (int) $p->total_bayar; @endphp
          <tr class="odd:bg-white even:bg-slate-50 hover:bg-blue-50 dark:odd:bg-slate-800 dark:even:bg-slate-700 dark:hover:bg-slate-700 transition">
            <td class="px-4 py-3 text-slate-600 dark:text-slate-400">{{ $p->created_at?->format('d/m/Y H:i') }}</td>
            <td class="px-4 py-3">{{ $p->nama_lengkap }}</td>
            <td class="px-4 py-3">{{ $p->kelasBus->nama ?? '-' }}</td>
            <td class="px-4 py-3">{{ $p->jumlah_penumpang }}</td>
            <td class="px-4 py-3">{{ $p->jumlah_lansia }}</td>
            <td class="px-4 py-3">{{ format_rupiah($p->harga_tiket) }}</td>
            <td class="px-4 py-3">{{ format_rupiah($p->total) }}</td>
            <td class="px-4 py-3">{{ format_rupiah($p->potongan) }}</td>
            <td class="px-4 py-3 font-semibold">{{ format_rupiah($p->total_bayar) }}</td>
            <td class="px-4 py-3">{{ optional($p->tanggal_keberangkatan)->format('d/m/Y') }}</td>
            <td class="px-4 py-3"><a href="/pemesanans/{{ $p->id }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 active:scale-[0.99] transition dark:bg-pink-600 dark:text-white dark:ring-pink-700/40 dark:hover:bg-pink-500">Detail</a></td>
          </tr>
        @empty
          <tr>
            <td colspan="11" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada data.</td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        <tr class="bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-200">
          <td class="px-4 py-3 font-semibold" colspan="8">Total Pemasukan (halaman ini)</td>
          <td class="px-4 py-3 font-semibold">{{ format_rupiah(($pemesanans ?? collect())->sum('total_bayar') ?: $sum) }}</td>
          <td class="px-4 py-3" colspan="2"></td>
        </tr>
      </tfoot>
    </table>
  </div>

  @if(method_exists(($pemesanans ?? null), 'links'))
    <div class="mt-4">{{ $pemesanans->links() }}</div>
  @endif
@endsection
