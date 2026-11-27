---
name: ical-sync
description: Sinkronisasi kalender iCal dua arah dengan Airbnb, Booking.com, dan platform sejenis (impor blokir tanggal, ekspor feed ketersediaan, deteksi konflik). Gunakan setiap kali pekerjaan menyangkut platform luar, link .ics, sinkronisasi kalender, atau bentrok jadwal antar kanal.
license: MIT
---

# Sinkronisasi iCal

Booking dari platform luar tidak berada dalam transaksi database kita, jadi risiko bentrok tidak bisa nol. Tujuan: perkecil jendela risikonya dan deteksi cepat.

## Impor
- Kolom `units.ical_import_url` (bisa lebih dari satu: tabel `unit_calendars` dengan `provider`, `url`, `last_synced_at`, `last_error`).
- Job terjadwal tiap 10-15 menit (`Schedule::job(...)->everyTenMinutes()->withoutOverlapping()`), per kalender dengan timeout dan retry.
- Parse VEVENT (gunakan library iCal yang terawat, cek versi dan kompatibilitasnya sebelum memasang). Tangani `DTSTART/DTEND` bertipe DATE dan DATE-TIME, `DTEND` eksklusif.
- Simpan ke `blocked_dates` dengan `source = 'ical:<provider>'`. Sinkronisasi bersifat replace per sumber dalam transaksi (hapus blokir lama sumber itu lalu isi ulang), jangan menyentuh blokir manual.
- Abaikan event yang berasal dari feed ekspor kita sendiri (hindari loop) dengan menandai UID kita.
- Jika terdapat booking kita (`paid`/`confirmed`) yang tumpang tindih dengan blokir impor baru: tandai `conflict`, kirim notifikasi ke admin (Filament notification + email). Jangan membatalkan otomatis.
- Gagal fetch: catat `last_error`, tampilkan di admin, jangan menghapus blokir lama.

## Ekspor
- Route `GET /ical/{unit:ical_export_token}.ics`, token acak panjang per unit, bisa diganti dari admin. Tanpa autentikasi lain.
- Isi: booking `paid`/`confirmed`/`pending` yang belum kedaluwarsa dan blokir manual, sebagai VEVENT `SUMMARY: Reserved`, tanpa data pribadi tamu.
- `Cache-Control` singkat dan `Content-Type: text/calendar; charset=utf-8`.
- Admin menyalin URL ekspor ke pengaturan Airbnb/Booking.com.

## Admin
Di UnitResource: URL impor, tombol "Sinkron sekarang", waktu sinkron terakhir, status/ error, URL ekspor dengan tombol salin dan regenerasi token.

## Test
- Parse feed contoh (DATE dan DATE-TIME), impor idempoten (dua kali hasil sama), konflik terdeteksi, ekspor tidak membocorkan data tamu, token salah 404.
- Gunakan `Http::fake()` dengan fixture `.ics` di `tests/Fixtures`.
