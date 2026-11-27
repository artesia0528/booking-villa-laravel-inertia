---
name: visual-first-ui
description: Panduan desain visual first untuk website villa (hero layar penuh, foto besar, whitespace, tipografi, animasi motion-v, performa gambar, mobile first). Gunakan setiap kali mendesain atau menata tampilan halaman, memilih tipografi dan warna, menambah animasi, mengoptimasi gambar, atau ketika pengguna bilang "bagus", "premium", "estetik", "visual".
license: MIT
---

# Visual first design

Foto adalah produk. Layout menyingkir, foto bicara.

## Arah desain
- Tentukan arah sebelum koding: nuansa (tropis hangat, minimalis mewah, dst.), 1 font display + 1 font teks (Google Fonts, `font-display: swap`), palet 1 warna utama + netral + 1 aksen. Simpan sebagai token CSS di Tailwind v4 (`@theme`), jangan hardcode warna di komponen.
- Hindari tampilan template generik: jangan kartu seragam di mana-mana, gradient ungu default, atau ikon emoji sebagai dekorasi. Beri ritme: seksi penuh lebar bergantian dengan grid asimetris.
- Whitespace besar, teks singkat, judul besar, satu CTA jelas per layar.

## Hero
- Layar penuh (`min-h-svh`), gambar atau video pendek (muted, loop, playsInline, poster), overlay gradient agar teks terbaca (kontras minimal WCAG AA).
- Gambar LCP: `fetchpriority="high"`, tidak lazy, ukuran responsif (`srcset`/`sizes`). Video hanya dimuat di layar besar atau koneksi baik; mobile pakai poster.
- Konten hero berasal dari `page-sections-cms`.

## Gambar
- Dari Media Library: WebP/AVIF, beberapa ukuran, `width`/`height` eksplisit (hindari layout shift), `loading="lazy"` di bawah fold, placeholder blur/warna dominan.
- Gallery: grid masonry/asimetris, lightbox dengan keyboard dan swipe, filter kategori.
- Detail villa: galeri atas yang imersif, fasilitas dengan ikon konsisten (satu set, mis. lucide), peta lokasi, kalender, ringkasan harga lengket di desktop dan bar bawah di mobile.

## Animasi (motion-v)
- Tujuan: memberi arah dan rasa halus, bukan pamer. Fade/slide ringan saat masuk viewport (`whileInView`, `once: true`), parallax tipis pada hero, transisi halaman singkat.
- Durasi 0.3 sampai 0.8 detik, easing lembut. Animasikan `opacity` dan `transform` saja.
- Hormati `prefers-reduced-motion`: matikan parallax dan gerak besar.
- Jangan menganimasikan konten penting sampai terlambat terbaca. Tidak ada animasi yang memblokir interaksi.

## Mobile first
- Desain 375px dulu. Target sentuh minimal 44px. Navigasi sederhana dengan CTA "Pesan" selalu terjangkau.
- Uji di jaringan lambat. Target Lighthouse mobile: Performance di atas 85, CLS di bawah 0.1, LCP di bawah 2.5 detik.

## Mode gelap
Opsional. Jika dibuat, definisikan token untuk kedua mode dan uji kontras foto + teks.

## Checklist sebelum selesai
Kontras teks di atas foto, ukuran gambar sesuai, tidak ada layout shift, fokus keyboard terlihat, reduced motion bekerja, tampilan 375px/768px/1280px rapi.
