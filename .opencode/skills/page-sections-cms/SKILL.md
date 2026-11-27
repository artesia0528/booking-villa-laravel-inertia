---
name: page-sections-cms
description: Sistem konten halaman yang bisa diedit admin tanpa ubah kode (hero background dan headline, section home, our story, FAQ, terms, gallery) menggunakan tabel page_sections dengan JSON translatable dan media. Gunakan setiap kali pengguna ingin konten, gambar latar, headline, atau section di halaman publik bisa diubah dari admin.
license: MIT
---

# CMS section halaman

Tujuan: admin mengubah isi tiap halaman (background hero, headline, subheadline, CTA, section lain) tanpa deploy.

## Model data
`page_sections`:
- `page` (string: home, about, facilities, ...), `key` (hero, intro, featured, testimonials, cta, ...), `type` (hero|text|image_text|cards|gallery|faq|cta)
- `content` (JSON translatable: judul, subjudul, teks, label tombol per locale)
- `settings` (JSON non-translatable: tautan tombol, tata letak, overlay opacity, tampil/sembunyi)
- `sort_order`, `is_active`
- Media Library: koleksi `background`, `images` per section.
Unik: (`page`, `key`).

Daftar section dan field per tipe didefinisikan di satu tempat (`App\Support\SectionRegistry` atau enum), dipakai oleh seeder, Filament, dan frontend agar tidak ada ketidaksinkronan.

## Admin (Filament)
- Resource/halaman per page, atau satu `PageSectionResource` dengan filter `page`. Form dibangun dari registry: field berbeda per `type`.
- Section dapat diurutkan (reorderable), diaktifkan/dinonaktifkan.
- Hero: upload gambar atau video pendek, atur overlay, headline dan subheadline per bahasa.
- Tombol "Lihat di situs" membuka halaman publik.
- Validasi ukuran dan tipe media; kompres gambar otomatis ke WebP.

## Frontend
- Controller memuat `PageSection::forPage('home')->active()->ordered()` lewat Resource yang sudah menerjemahkan ke locale aktif.
- Halaman Vue merender section lewat map `type -> komponen` (`SectionRenderer.vue`). Jangan membuat if-else panjang.
- Setiap komponen punya default aman bila konten kosong. Jangan sampai halaman rusak karena field kosong.
- Cache hasil per page + locale (tag cache), invalidasi saat admin menyimpan.
- Jangan merender HTML mentah dari admin kecuali lewat sanitizer (mis. `mews/purifier`) atau editor yang terbatas.

## Seeder
Sediakan `PageSectionSeeder` berisi konten awal id/en sehingga situs langsung tampil benar pada instalasi baru.
