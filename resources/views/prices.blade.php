<x-layouts.public>
  <h2 class="text-xl font-semibold mb-4">Daftar Harga</h2>
  <div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full">
      <thead>
        <tr class="bg-gray-50 text-left">
          <th class="px-4 py-2">Kelas</th>
          <th class="px-4 py-2">Harga per Penumpang</th>
        </tr>
      </thead>
      <tbody>
        @foreach($classes as $c)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $c['name'] }}</td>
            <td class="px-4 py-2">{{ rupiah($c['price']) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <p class="text-xs text-gray-500 mt-3">Diskon lansia 10% per lansia.</p>
</x-layouts.public>

