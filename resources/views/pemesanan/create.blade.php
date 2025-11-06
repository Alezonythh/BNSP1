@extends('layouts.app')

@section('content')
  <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-800 dark:text-slate-100 mb-4">Form Pemesanan Tiket</h2>

  @if ($errors->any())
    <x-alert type="error" :message="$errors->first()" />
  @endif

  <div class="grid md:grid-cols-3 gap-6">
    <form action="/pesan" method="POST" class="md:col-span-2 rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6">
      @csrf

      <div class="grid md:grid-cols-2 gap-4">
        <x-input name="nama_lengkap" label="Nama Lengkap" required />

        <x-input name="no_identitas" label="No. Identitas" placeholder="16 digit KTP" maxlength="16" required />

        <x-input name="no_hp" label="No. HP" placeholder="09xxxxxxxxx" required />

        <x-select name="kelas_bus_id" id="kelas_bus_id" label="Kelas Bus" required>
          <option value="">Pilih kelas</option>
          @foreach(($kelasOptions ?? []) as $opt)
            <option value="{{ $opt->id ?? ($opt['id'] ?? '') }}"
                    data-harga="{{ $opt->harga_tiket ?? ($opt['harga_tiket'] ?? 0) }}"
                    @php($selectedId = old('kelas_bus_id', request('kelas')))
                    @selected($selectedId == ($opt->id ?? ($opt['id'] ?? null)))>
              {{ $opt->nama ?? ($opt['nama'] ?? '') }} - {{ format_rupiah($opt->harga_tiket ?? ($opt['harga_tiket'] ?? 0)) }}
            </option>
          @endforeach
        </x-select>

        <div>
          <label for="tgl_picker" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Keberangkatan <span class="text-red-600">*</span></label>
          <input type="date" id="tgl_picker"
                 class="mt-1 block w-full rounded-2xl shadow-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2"
                 aria-describedby="tgl-hint">
          <input type="hidden" name="tanggal_keberangkatan" id="tanggal_keberangkatan" value="{{ old('tanggal_keberangkatan') }}">
          <p id="tgl-hint" class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tanggal disimpan sebagai format dd/mm/yyyy.</p>
          @error('tanggal_keberangkatan')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <x-input name="jumlah_penumpang" id="jumlah_penumpang" label="Jumlah Penumpang" type="number" min="1" max="5" step="1" value="{{ old('jumlah_penumpang', 1) }}" required hint="Isi 1 sampai 5" />

        <x-input name="jumlah_lansia" id="jumlah_lansia" label="Jumlah Lansia" type="number" min="0" max="5" step="1" value="{{ old('jumlah_lansia', 0) }}" required hint="Tidak boleh melebihi jumlah penumpang" />
      </div>

      <div class="mt-4 flex gap-3">
        <button type="button" id="btnHitung" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 active:scale-[0.99] transition dark:bg-pink-600 dark:text-white dark:ring-pink-700/40 dark:hover:bg-pink-500">Hitung Total</button>
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-medium ring-1 ring-slate-300 hover:bg-slate-50 active:scale-[0.99] transition dark:bg-pink-600 dark:text-white dark:ring-pink-700/40 dark:hover:bg-pink-500">Simpan Pemesanan</button>
      </div>
    </form>

    <aside class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 shadow-sm p-6 h-fit">
      <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-3">Ringkasan</h3>
      <dl class="text-sm space-y-2">
        <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">Total</dt><dd id="totalView" class="font-medium">Rp 0</dd></div>
        <div class="flex justify-between"><dt class="text-slate-600 dark:text-slate-400">Potongan</dt><dd id="potonganView" class="font-medium">Rp 0</dd></div>
        <div class="flex justify-between"><dt class="text-slate-800 dark:text-slate-100 font-semibold">Total Bayar</dt><dd id="bayarView" class="font-semibold">Rp 0</dd></div>
      </dl>
    </aside>
  </div>

  <script>
    // Calendar sync: native date input <-> hidden dd/mm/yyyy field
    const tglPicker = document.getElementById('tgl_picker');
    const tglHidden = document.getElementById('tanggal_keberangkatan');
    const toDMY = (ymd) => {
      if(!ymd) return '';
      const [y,m,d] = ymd.split('-');
      if(!y||!m||!d) return '';
      return `${d.padStart(2,'0')}/${m.padStart(2,'0')}/${y}`;
    };
    const toYMD = (dmy) => {
      if(!dmy) return '';
      const [d,m,y] = dmy.split('/');
      if(!y||!m||!d) return '';
      return `${y}-${m.padStart(2,'0')}-${d.padStart(2,'0')}`;
    };
    // Initialize picker from old hidden value
    if(tglHidden && tglHidden.value){
      const ymd = toYMD(tglHidden.value);
      if(ymd) tglPicker.value = ymd;
    }
    tglPicker && tglPicker.addEventListener('change', () => {
      tglHidden.value = toDMY(tglPicker.value);
    });
    const kelasEl = document.getElementById('kelas_bus_id');
    const penumpangEl = document.getElementById('jumlah_penumpang');
    const lansiaEl = document.getElementById('jumlah_lansia');
    const totalView = document.getElementById('totalView');
    const potonganView = document.getElementById('potonganView');
    const bayarView = document.getElementById('bayarView');
    const btnHitung = document.getElementById('btnHitung');

    const rupiah = n => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n||0);

    function capLansia() {
      const max = Number(penumpangEl?.value || 0);
      if (!lansiaEl) return;
      lansiaEl.max = String(Math.min(Math.max(max, 0), 5));
      if (Number(lansiaEl.value) > max) lansiaEl.value = String(max);
      if (Number(lansiaEl.value) < 0 || isNaN(Number(lansiaEl.value))) lansiaEl.value = '0';
    }

    function calc() {
      const harga = Number(kelasEl?.selectedOptions?.[0]?.dataset?.harga || 0);
      const p = Number(penumpangEl?.value || 0);
      const l = Math.min(Number(lansiaEl?.value || 0), p);
      const total = p * harga;
      const disc = Math.round(l * harga * 0.10);
      const pay = total - disc;
      totalView.textContent = rupiah(total);
      potonganView.textContent = rupiah(disc);
      bayarView.textContent = rupiah(pay);
    }

    const handler = () => { capLansia(); calc(); };
    const bind = (el) => { if(!el) return; ['input','change'].forEach(evt => el.addEventListener(evt, handler)); };
    [kelasEl, penumpangEl, lansiaEl].forEach(bind);
    btnHitung && btnHitung.addEventListener('click', calc);
    capLansia();
    calc();
  </script>
@endsection
