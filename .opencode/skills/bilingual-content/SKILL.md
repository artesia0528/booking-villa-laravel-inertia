---
name: bilingual-content
description: Dukungan dua bahasa (Indonesia dan Inggris) untuk website villa, mencakup vue-i18n untuk teks UI, spatie/laravel-translatable untuk konten database, routing locale, language switcher, hreflang, dan format tanggal/uang. Gunakan setiap kali menambah teks yang tampil ke pengguna, field konten baru, halaman baru, email, atau pesan WhatsApp.
license: MIT
---

# Dua bahasa (id / en)

Locale: `id` (default) dan `en`. Daftar locale di `config/app.php` atau `config/locales.php`, satu sumber kebenaran.

## Dua jenis teks
1. **Teks UI** (tombol, label, pesan error): `vue-i18n`, file `resources/js/locales/{id,en}.json` atau lang Laravel yang dibagikan lewat Inertia shared props. Pilih satu mekanisme dan konsisten.
2. **Konten database** (nama villa, deskripsi, headline hero, FAQ, kebijakan): `spatie/laravel-translatable`, kolom JSON `{ "id": "...", "en": "..." }`. Di Filament pakai plugin translatable resmi Filament dengan locale switcher di form.

## Routing
Prefix locale: `/id/...` dan `/en/...` (atau `/` untuk id dan `/en/...` untuk en; pilih satu). Middleware `SetLocale` membaca prefix, lalu menyimpan ke session hanya sebagai preferensi awal. Redirect `/` berdasarkan preferensi/Accept-Language sekali saja. Slug unit: bisa translatable atau satu slug untuk semua locale (lebih sederhana, disarankan MVP).

## SEO
- `<link rel="alternate" hreflang="id|en|x-default">` di setiap halaman.
- `<html lang>` mengikuti locale. Title dan description per locale.
- Sitemap memuat kedua versi.

## Aturan
- Tidak ada string hardcode di Vue maupun Blade/email. Tambahkan kunci di kedua bahasa dalam commit yang sama.
- Fallback: jika terjemahan `en` kosong, tampilkan `id` (atau sebaliknya sesuai config) dan beri penanda di admin agar admin tahu ada yang belum diterjemahkan.
- Kunci i18n bernama hierarkis: `booking.checkout.pay_now`.
- Format: tanggal memakai `Intl.DateTimeFormat(locale)`, uang `Intl.NumberFormat(locale, {style:'currency', currency:'IDR', maximumFractionDigits:0})`.
- Email dan pesan WhatsApp mengikuti locale tamu yang disimpan di booking (`bookings.locale`).
- Pesan validasi Laravel: sediakan `lang/id` dan `lang/en`.
- Tambahkan test yang memastikan kunci `id.json` dan `en.json` identik.
