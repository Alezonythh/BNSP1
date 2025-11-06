<x-layouts.public>
  <h2 class="text-xl font-semibold mb-4">Struk Pemesanan</h2>
  <div class="bg-white rounded shadow p-4">
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <div class="text-sm text-gray-500">Nama</div>
        <div class="font-medium">{{ $ticket->nama }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">No. KTP</div>
        <div class="font-medium">{{ $ticket->ktp }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">No. HP</div>
        <div class="font-medium">{{ $ticket->no_hp }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">Kelas Bus</div>
        <div class="font-medium">{{ $class['name'] ?? $ticket->kelas }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">Tanggal</div>
        <div class="font-medium">{{ $ticket->tanggal->format('d/m/Y') }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">Penumpang / Lansia</div>
        <div class="font-medium">{{ $ticket->jml_penumpang }} / {{ $ticket->jml_lansia }}</div>
      </div>
    </div>
    <hr class="my-4">
    <div class="grid md:grid-cols-4 gap-4 text-sm">
      <div>Harga: <span class="font-medium">{{ rupiah($ticket->harga) }}</span></div>
      <div>Total: <span class="font-medium">{{ rupiah($ticket->total) }}</span></div>
      <div>Potongan: <span class="font-medium">{{ rupiah($ticket->potongan) }}</span></div>
      <div class="font-semibold">Total Bayar: <span>{{ rupiah($ticket->total_bayar) }}</span></div>
    </div>
  </div>

  <div class="mt-4 flex gap-2">
    <a href="{{ route('tickets.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Pesan Lagi</a>
    <a href="{{ route('tickets.rekap') }}" class="bg-gray-100 text-gray-800 px-4 py-2 rounded hover:bg-gray-200">Lihat Rekap</a>
  </div>
</x-layouts.public>

