## Tiket Bus AKAP BogorBandung (Laravel)

Aplikasi pemesanan tiket bus antarkota (Bogor–Bandung) dengan fitur daftar kelas, daftar harga, pemesanan tiket dengan diskon lansia, dan rekap pemesanan. UI menggunakan Tailwind CSS + Vite.

### Fitur
- Menu: Beranda, Kelas Bus, Daftar Harga, Pesan Tiket, Rekap
- Kelas bus (Ekonomi/Bisnis/Eksekutif) dengan harga, foto, dan embed YouTube per kelas
- Form pemesanan dengan validasi server-side dan perhitungan: total, potongan lansia 10%/lansia, total bayar
- Simpan ke MySQL (snapshot harga_tiket) dan tampilkan struk
- Halaman rekap (tabel) dan komponen kecil (alert, input, select, yt-embed)
- Helper global `format_rupiah()` untuk format mata uang Indonesia

### Setup (Langkah demi langkah)
1) Salin file environment dan generate key
- `cp .env.example .env`
- `php artisan key:generate`

2) Konfigurasi database di `.env`
- Set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

3) Migrasi dan seeder
- `php artisan migrate --seed`

4) (Opsional) Konfigurasi storage publik untuk gambar kelas
- Pastikan `.env` berisi: `FILESYSTEM_DISK=public`
- `php artisan storage:link`
- Simpan gambar contoh di `storage/app/public/kelas/...` dan simpan path relatif (mis. `kelas/ekonomi.jpg`) pada kolom `url_foto`. Atau gunakan URL placeholder (mis. `https://via.placeholder.com/640x360?text=Ekonomi`).

5) Vite/Tailwind Dev Server
- `npm run dev`

6) Jalankan server aplikasi
- `php artisan serve`

### Aturan Form Pemesanan (Validasi)
- `nama_lengkap`: required, string
- `no_identitas`: required, digits:16
- `no_hp`: required, regex: `^[0-9]{9,15}$`
- `kelas_bus_id`: required, exists:kelas_buses,id
- `tanggal_keberangkatan`: required, format `d/m/Y` (disimpan sebagai `Y-m-d`)
- `jumlah_penumpang`: required, integer, between:1,5
- `jumlah_lansia`: required, integer, min:0, lte:jumlah_penumpang

Perhitungan:
- `total = jumlah_penumpang * harga_tiket`
- `potongan = jumlah_lansia * 10% * harga_tiket`
- `total_bayar = total - potongan`

### Struktur Folder Utama
- Model: `app/Models/KelasBus.php`, `app/Models/Pemesanan.php`
- Controller: `app/Http/Controllers/{HomeController,KelasBusController,HargaController,PemesananController}.php`
- View Layout: `resources/views/layouts/app.blade.php`
- View Halaman: 
  - `resources/views/home/index.blade.php`
  - `resources/views/kelas/index.blade.php`
  - `resources/views/harga/index.blade.php`
  - `resources/views/pemesanan/{create,index,show}.blade.php`
- Komponen Blade: `resources/views/components/{alert,input,select,yt-embed}.blade.php`
- Migrasi: `database/migrations/*create_kelas_buses_table.php`, `*create_pemesanans_table.php`
- Seeder: `database/seeders/KelasBusSeeder.php`
- Helper: `app/Helpers/helpers.php` (autoload via composer) dengan `format_rupiah()`
- Test: `tests/Feature/PemesananTest.php`

### Perintah Menjalankan Proyek
- `cp .env.example .env`
- `php artisan key:generate`
- (Edit variabel `DB_*` di `.env`)
- `php artisan migrate --seed`
- `npm run dev`
- `php artisan serve`
