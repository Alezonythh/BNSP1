<x-layouts.public>
  <h2 class="text-xl font-semibold mb-4">Rekap Pemesanan</h2>
  <div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full">
      <thead>
        <tr class="bg-gray-50 text-left">
          <th class="px-4 py-2">Waktu</th>
          <th class="px-4 py-2">Nama</th>
          <th class="px-4 py-2">Kelas</th>
          <th class="px-4 py-2">Tgl</th>
          <th class="px-4 py-2">P/L</th>
          <th class="px-4 py-2">Total</th>
          <th class="px-4 py-2">Bayar</th>
          <th class="px-4 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($tickets as $t)
          <tr class="border-t">
            <td class="px-4 py-2 text-sm text-gray-600">{{ $t->created_at->format('d/m/Y H:i') }}</td>
            <td class="px-4 py-2">{{ $t->nama }}</td>
            <td class="px-4 py-2">{{ $classes[$t->kelas] ?? $t->kelas }}</td>
            <td class="px-4 py-2">{{ $t->tanggal->format('d/m/Y') }}</td>
            <td class="px-4 py-2">{{ $t->jml_penumpang }}/{{ $t->jml_lansia }}</td>
            <td class="px-4 py-2">{{ rupiah($t->total) }}</td>
            <td class="px-4 py-2 font-semibold">{{ rupiah($t->total_bayar) }}</td>
            <td class="px-4 py-2"><a href="{{ route('tickets.show', $t) }}" class="text-blue-600 hover:underline">Struk</a></td>
          </tr>
        @empty
          <tr><td class="px-4 py-6 text-center text-gray-500" colspan="8">Belum ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-4">{{ $tickets->links() }}</div>
</x-layouts.public>

