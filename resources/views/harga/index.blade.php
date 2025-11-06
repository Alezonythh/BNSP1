@extends('layouts.app')

@section('content')
  <div class="mb-6">
    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-800 dark:text-slate-100">Daftar Harga</h2>
    <p class="text-slate-700 dark:text-slate-300 mt-1">Harga tiket per penumpang untuk setiap kelas bus.</p>
  </div>

  <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 mb-4 flex items-start gap-2">
    <span class="text-xl" aria-hidden="true">🛡️</span>
    <p class="text-sm text-slate-700 dark:text-slate-300">Harga sudah termasuk asuransi dasar.</p>
  </div>

  <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-100">
        <tr>
          <th class="px-4 py-3 text-left font-semibold">No</th>
          <th class="px-4 py-3 text-left font-semibold">Kelas</th>
          <th class="px-4 py-3 text-left font-semibold">Harga</th>
          <th class="px-4 py-3 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @php $no = 1; @endphp
        @forelse(($kelas ?? []) as $item)
          <tr class="odd:bg-white even:bg-slate-50 hover:bg-blue-50 dark:odd:bg-slate-800 dark:even:bg-slate-700 dark:hover:bg-slate-700 transition">
            <td class="px-4 py-3">{{ $no++ }}</td>
            <td class="px-4 py-3">{{ $item->nama }}</td>
            <td class="px-4 py-3 font-medium text-slate-800 dark:text-slate-100">{{ format_rupiah($item->harga_tiket) }}</td>
            <td class="px-4 py-3">
              <a href="/pesan?kelas={{ $item->id }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 active:scale-[0.99] transition text-slate-800 bg-white dark:bg-pink-600 dark:text-white dark:ring-pink-700/40 dark:hover:bg-pink-500">Pesan</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="px-4 py-6 text-center text-slate-500">Data belum tersedia.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
