@extends('layouts.app')

@section('content')
  <section class="rounded-2xl bg-gradient-to-br from-sky-50 to-indigo-50 ring-1 ring-slate-200 shadow-sm p-8 mb-10">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <div>
        <h1 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-800 dark:text-slate-100 mb-3">Tiket Bus AKAP BogorBandung</h1>
        <p class="text-slate-700 dark:text-slate-300 mb-5">Pesan tiket bus antarkota dengan mudah. Pilih kelas, cek harga, dan nikmati diskon 10% untuk penumpang lansia.</p>
        <div class="flex flex-wrap gap-3">
          <a href="/pesan" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 active:scale-[0.99] transition bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100">Pesan Tiket</a>
          <a href="/harga" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 active:scale-[0.99] transition bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100">Lihat Harga</a>
        </div>
      </div>
      <div class="grid grid-cols-3 gap-3">
        <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 text-center">
          <div class="text-2xl mb-1">🚌</div>
            <div class="font-medium dark:text-slate-100">Nyaman</div>
            <div class="text-slate-500 dark:text-slate-400 text-sm">Armada terawat</div>
        </div>
        <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 text-center">
          <div class="text-2xl mb-1">⏱️</div>
            <div class="font-medium dark:text-slate-100">Tepat Waktu</div>
            <div class="text-slate-500 dark:text-slate-400 text-sm">Jadwal jelas</div>
        </div>
        <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 text-center">
          <div class="text-2xl mb-1">💳</div>
            <div class="font-medium dark:text-slate-100">Harga Jelas</div>
            <div class="text-slate-500 dark:text-slate-400 text-sm">Tanpa biaya tersembunyi</div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <a href="/kelas-bus" class="group rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 hover:shadow transition transform hover:scale-[1.01]">
        <div class="flex items-start gap-3">
          <div class="text-3xl">🚌</div>
          <div>
            <div class="font-semibold text-slate-800 dark:text-slate-100 mb-1">Kelas Bus</div>
            <p class="text-slate-600 dark:text-slate-300 text-sm">Lihat pilihan Ekonomi, Bisnis, dan Eksekutif dengan fasilitasnya.</p>
            <span class="inline-block mt-3 text-blue-600 text-sm group-hover:underline">Selengkapnya →</span>
          </div>
        </div>
      </a>

      <a href="/harga" class="group rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 hover:shadow transition transform hover:scale-[1.01]">
        <div class="flex items-start gap-3">
          <div class="text-3xl">💰</div>
          <div>
            <div class="font-semibold text-slate-800 dark:text-slate-100 mb-1">Daftar Harga</div>
            <p class="text-slate-600 dark:text-slate-300 text-sm">Harga mulai {{ format_rupiah(100000) }}. Transparan dan kompetitif.</p>
            <span class="inline-block mt-3 text-blue-600 text-sm group-hover:underline">Lihat harga →</span>
          </div>
        </div>
      </a>

      <a href="/pesan" class="group rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 hover:shadow transition transform hover:scale-[1.01]">
        <div class="flex items-start gap-3">
          <div class="text-3xl">📝</div>
          <div>
            <div class="font-semibold text-slate-800 dark:text-slate-100 mb-1">Pesan Tiket</div>
            <p class="text-slate-600 dark:text-slate-300 text-sm">Alur cepat 3 langkah: isi data → pilih kelas → konfirmasi.</p>
            <span class="inline-block mt-3 text-blue-600 text-sm group-hover:underline">Mulai pesan →</span>
          </div>
        </div>
      </a>
    </div>
  </section>
@endsection
