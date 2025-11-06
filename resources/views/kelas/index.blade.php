@extends('layouts.app')

@section('content')
  <div class="mb-6">
    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-800 dark:text-slate-100">Kelas Bus</h2>
    <p class="text-slate-700 dark:text-slate-300 mt-1">Pilih kelas yang sesuai kebutuhan Anda. Setiap kelas memiliki fasilitas berbeda dan harga transparan.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse(($kelas ?? []) as $item)
      <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm overflow-hidden flex flex-col p-6">
        @if($item->url_foto)
          @php
            $foto = $item->url_foto;
            if ($foto && !\Illuminate\Support\Str::startsWith($foto, ['http://','https://','/'])) {
                $foto = asset('storage/' . ltrim($foto, '/'));
            }
          @endphp
          <img src="{{ $foto }}" alt="{{ $item->nama }}" class="w-full h-44 object-cover rounded-2xl mb-4">
        @else
          <div class="w-full h-44 bg-slate-100 flex items-center justify-center text-slate-500">Tidak ada foto</div>
        @endif

        <div class="flex-1 flex flex-col gap-3">
          <div class="flex items-baseline justify-between gap-3">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100 tracking-tight">{{ $item->nama }}</h3>
            <div class="text-blue-700 dark:text-blue-300 font-semibold whitespace-nowrap">{{ format_rupiah($item->harga_tiket) }}</div>
          </div>
          <p class="text-slate-700 dark:text-slate-300 text-sm">Kenyamanan dan keandalan untuk perjalanan Bogor–Bandung. Pilih kelas favorit Anda dan nikmati perjalanan yang aman dan tepat waktu.</p>

          @if(!empty($item->url_video_youtube))
            <x-yt-embed :videoId="$item->url_video_youtube" />
          @endif

          <div class="mt-auto pt-2">
            <a href="/pesan?kelas={{ $item->id }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 active:scale-[0.99] transition text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-800">
              Pesan Kelas Ini
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="text-slate-500">Kelas belum tersedia.</div>
    @endforelse
  </div>
@endsection
