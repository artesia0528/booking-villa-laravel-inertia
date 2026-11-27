---
name: filament-admin
description: Panel admin Filament 5 untuk villa (resource unit/booking/transaksi, dashboard pemasukan dengan grafik dan filter periode, upload foto, field dua bahasa, kontrol akses). Gunakan setiap kali membuat atau mengubah apa pun di /admin, app/Filament, widget dashboard, tabel dengan filter tanggal, atau halaman pengaturan admin.
license: MIT
---

# Filament admin

Filament 5 berjalan di Livewire 4 dan Tailwind v4, terpisah dari aplikasi Inertia/Vue. Panel `admin` di `/admin`.

**Sebelum menulis resource, cek dokumentasi versi terpasang** (`composer show filament/filament`, https://filamentphp.com/docs). Di Filament 4/5, form dan infolist memakai `Filament\Schemas\Schema` dan struktur folder resource berbeda dari v3. Gunakan generator (`php artisan make:filament-resource`) dan ikuti hasilnya, jangan menyalin pola v3.

## Setup
- `php artisan make:filament-theme admin`, daftarkan lewat `viteTheme()` di `AdminPanelProvider`. CSS panel terpisah dari `resources/js/app.ts`.
- `User implements FilamentUser`, `canAccessPanel()` hanya untuk role admin. Uji bahwa user biasa mendapat 403.
- Locale panel mengikuti `config('app.locale')`; terjemahkan label lewat file lang.

## Resource yang dibutuhkan
- **PropertyResource, UnitResource**: field dua bahasa (translatable plugin), foto (Media Library, reorderable), fasilitas, harga, kapasitas, pengaturan kanal booking. Field lanjutan (quantity, parent) di section "Advanced" yang bisa dilipat.
- **RateRuleResource** (relation manager di Unit).
- **BookingResource**: kolom code, unit, tamu, tanggal, sumber, status, total. Filter: status, sumber, periode (DatePicker dari/sampai), unit. Aksi: input booking manual (memanggil `CreateBooking`, jangan `create` langsung), batalkan, tandai lunas manual (WhatsApp), refund.
- **BlockedDateResource** (kalender blokir).
- **Pengaturan**: nomor WA, sosmed, link platform, kebijakan, teks default pesan WA.
- Konten halaman: lihat skill `page-sections-cms`.

## Dashboard
Widget di `app/Filament/Widgets`:
- Stats: total pemasukan periode, jumlah booking, okupansi, rata-rata nilai booking.
- Chart pemasukan per hari/minggu/bulan (line/bar), chart pemasukan per sumber (doughnut).
- Tabel transaksi terbaru.
- Filter periode global lewat `HasFiltersSchema`/page filters (preset: hari ini, 7 hari, 30 hari, bulan ini, tahun ini, kustom). Semua widget membaca filter yang sama.

Aturan query laporan:
- Pemasukan = booking `paid`/`confirmed` per `paid_at`. Jangan menjumlah booking `pending`.
- Okupansi = malam terisi / (malam tersedia x quantity). Hitung dari `booking_nights`.
- Hindari N+1 (`->with()`), agregasi di SQL, bukan di koleksi PHP. Cache hasil ringan 1-5 menit jika berat.
- Sertakan semua `source`, bukan hanya web.

## Aturan
- Aksi yang membuat/mengubah booking harus lewat Action class booking engine.
- Hak akses: jika ada lebih dari satu level admin, gunakan policy + spatie/laravel-permission.
- Jangan menambah plugin pihak ketiga sebelum memastikan mendukung Filament 5.
- Setiap resource punya test Pest (Livewire test) minimal untuk list, create, dan akses.
