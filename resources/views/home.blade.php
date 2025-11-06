<x-layouts.public>
  <div class="grid md:grid-cols-2 gap-6 items-center">
    <div>
      <h1 class="text-2xl font-semibold mb-2">Tiket Bus AKAP Bogor - Bandung</h1>
      <p class="text-gray-600 mb-4">Pilih kelas favorit Anda, cek harga, dan pesan tiket dengan mudah. Diskon 10% untuk penumpang lansia.</p>
      <div class="space-x-2">
        <a href="{{ route('tickets.create') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Pesan Tiket</a>
        <a href="{{ route('prices') }}" class="inline-block bg-gray-100 text-gray-800 px-4 py-2 rounded hover:bg-gray-200">Lihat Harga</a>
      </div>
    </div>
    <div class="grid grid-cols-3 gap-3">
      @foreach($classes as $c)
        <div class="bg-white p-3 rounded shadow">
          <img src="{{ $c['image'] }}" alt="{{ $c['name'] }}" class="w-full h-28 object-cover rounded">
          <div class="mt-2 text-sm">
            <div class="font-medium">{{ $c['name'] }}</div>
            <div class="text-gray-600">{{ rupiah($c['price']) }}</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</x-layouts.public>

