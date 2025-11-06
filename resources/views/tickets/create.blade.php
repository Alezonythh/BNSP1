<x-layouts.public>
  <h2 class="text-xl font-semibold mb-4">Pesan Tiket</h2>
  @if ($errors->any())
    <div class="mb-4 p-3 rounded bg-red-50 text-red-700 border border-red-200">
      <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('tickets.store') }}" method="POST" class="bg-white rounded shadow p-4 grid md:grid-cols-2 gap-4">
    @csrf
    <div>
      <label class="block text-sm font-medium">Nama</label>
      <input type="text" name="nama" value="{{ old('nama') }}" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">No. KTP (16 digit)</label>
      <input type="text" name="ktp" value="{{ old('ktp') }}" maxlength="16" pattern="\d{16}" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">No. HP (9-15 digit)</label>
      <input type="text" name="no_hp" value="{{ old('no_hp') }}" pattern="\d{9,15}" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Kelas Bus</label>
      <select name="kelas" id="kelas" class="mt-1 w-full border rounded px-3 py-2" required>
        <option value="">Pilih kelas</option>
        @foreach($classes as $c)
          <option value="{{ $c['key'] }}" data-price="{{ $c['price'] }}" @selected(old('kelas') === $c['key'])>{{ $c['name'] }} - {{ rupiah($c['price']) }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium">Tanggal (dd/mm/yyyy)</label>
      <input type="text" name="tanggal" value="{{ old('tanggal') }}" placeholder="dd/mm/yyyy" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Jumlah Penumpang (1-5)</label>
      <input type="number" name="jml_penumpang" id="jml_penumpang" value="{{ old('jml_penumpang', 1) }}" min="1" max="5" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Jumlah Lansia (0 - penumpang)</label>
      <input type="number" name="jml_lansia" id="jml_lansia" value="{{ old('jml_lansia', 0) }}" min="0" max="5" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>

    <div class="md:col-span-2 bg-gray-50 border rounded p-3">
      <div class="flex flex-wrap gap-4 text-sm">
        <div>Harga: <span id="hargaView">Rp 0</span></div>
        <div>Total: <span id="totalView">Rp 0</span></div>
        <div>Potongan: <span id="potonganView">Rp 0</span></div>
        <div class="font-semibold">Total Bayar: <span id="bayarView">Rp 0</span></div>
      </div>
    </div>

    <div class="md:col-span-2">
      <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 dark:bg-pink-600 dark:hover:bg-pink-500">Simpan & Lihat Struk</button>
    </div>
  </form>

  <script>
    const rupiah = n => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n||0);
    const kelasEl = document.querySelector('#kelas');
    const penumpangEl = document.querySelector('#jml_penumpang');
    const lansiaEl = document.querySelector('#jml_lansia');
    const hargaView = document.querySelector('#hargaView');
    const totalView = document.querySelector('#totalView');
    const potonganView = document.querySelector('#potonganView');
    const bayarView = document.querySelector('#bayarView');

    function calc() {
      const price = Number(kelasEl.selectedOptions[0]?.dataset.price || 0);
      const p = Number(penumpangEl.value || 0);
      const l = Math.min(Number(lansiaEl.value || 0), p);
      const total = p * price;
      const disc = Math.round(l * price * 0.10);
      const pay = total - disc;
      hargaView.textContent = rupiah(price);
      totalView.textContent = rupiah(total);
      potonganView.textContent = rupiah(disc);
      bayarView.textContent = rupiah(pay);
      lansiaEl.max = p;
    }
    [kelasEl, penumpangEl, lansiaEl].forEach(el => el && el.addEventListener('input', calc));
    calc();
  </script>
</x-layouts.public>
