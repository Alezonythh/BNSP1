<x-layouts.public>
  <h2 class="text-xl font-semibold mb-4">Kelas Bus</h2>
  <div class="grid md:grid-cols-3 gap-6">
    @foreach($classes as $c)
      <div class="bg-white rounded shadow overflow-hidden">
        <img src="{{ $c['image'] }}" alt="{{ $c['name'] }}" class="w-full h-40 object-cover">
        <div class="p-4">
          <div class="font-semibold">{{ $c['name'] }}</div>
          <div class="text-gray-600 mb-2">Harga per penumpang: {{ rupiah($c['price']) }}</div>
          <div class="aspect-video">
            <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $c['youtube_id'] }}" title="YouTube video" frameborder="0" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</x-layouts.public>

