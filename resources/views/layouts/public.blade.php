<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AKAP BogorBandung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
          <a href="{{ route('home') }}" class="font-semibold text-lg">AKAP BogorBandung</a>
          <div class="space-x-4 text-sm">
            <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
            <a href="{{ route('classes') }}" class="hover:text-blue-600">Kelas Bus</a>
            <a href="{{ route('prices') }}" class="hover:text-blue-600">Daftar Harga</a>
            <a href="{{ route('tickets.create') }}" class="hover:text-blue-600">Pesan Tiket</a>
            <a href="{{ route('tickets.rekap') }}" class="hover:text-blue-600">Rekap</a>
          </div>
        </div>
      </div>
    </nav>
    <main class="max-w-6xl mx-auto p-4 sm:p-6 lg:p-8">
      @if (session('status'))
        <div class="mb-4 p-3 rounded bg-green-50 text-green-700 border border-green-200">{{ session('status') }}</div>
      @endif
      {{ $slot }}
    </main>
    <footer class="border-t bg-white py-6 mt-12">
      <div class="max-w-6xl mx-auto px-4 text-xs text-gray-500">&copy; {{ date('Y') }} AKAP BogorBandung</div>
    </footer>
  </body>
  </html>

