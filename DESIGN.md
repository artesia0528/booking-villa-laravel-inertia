# design.md — Coastal Tropical Luxury

Sumber: moodboard "Villa Bali – Coastal Tropical Luxury". Dokumen ini adalah **sumber kebenaran visual** untuk situs publik (Vue) dan tema panel admin (Filament). Jangan menambah warna atau font di luar dokumen ini tanpa memperbarui dokumen ini.

## 1. Karakter

Hangat, natural, tenang. Terasa seperti resort butik, bukan brosur wisata. **Foto adalah bintang, warna hanya pendukung.** Whitespace luas, teks singkat, satu CTA jelas per layar.

## 2. Warna

| Token               | Nama      | Hex       | Peran                                                 |
| ------------------- | --------- | --------- | ----------------------------------------------------- |
| `--color-sand`      | Sand      | `#FAF6EF` | Latar utama                                           |
| `--color-ink`       | Ink       | `#2B2622` | Teks dan heading                                      |
| `--color-ink-soft`  | Ink Soft  | `#5A5148` | Teks sekunder, caption                                |
| `--color-clay`      | Clay      | `#C2673F` | Aksen hangat (dekoratif, teks besar, ikon)            |
| `--color-clay-dark` | Clay Dark | `#A8552F` | **Tombol utama**, tautan aksi (teks putih di atasnya) |
| `--color-lagoon`    | Lagoon    | `#2F6F73` | Aksen laut, tombol sekunder, eyebrow label            |
| `--color-palm`      | Palm      | `#6B7F5E` | Hijau daun, status positif, ilustrasi                 |
| `--color-dune`      | Dune      | `#E8DFD0` | Garis, border, permukaan kartu                        |
| `--color-mist`      | Mist      | `#A9BFC0` | Placeholder laut, latar foto redup                    |

Pemakaian:

- Latar halaman `sand`, kartu/panel `#FFFFFF` atau `dune` tipis, border `dune`.
- Satu aksen dominan per layar (clay-dark untuk aksi, lagoon untuk informasi). Jangan mencampur keduanya dalam satu kelompok tombol sejajar selain pola 3 jalur booking.
- Tidak ada gradient dekoratif. Satu-satunya gradient: overlay gelap pada hero/foto agar teks terbaca.

Kontras (perkiraan, verifikasi dengan alat saat implementasi):

- Ink di atas Sand: sangat tinggi, aman untuk semua teks.
- Putih di atas Clay Dark: sekitar 5.2:1, **aman untuk teks tombol**.
- Lagoon di atas Sand: sekitar 5.4:1, aman.
- Putih di atas Clay `#C2673F`: sekitar 4:1, **tidak untuk teks kecil**. Pakai Clay hanya untuk elemen dekoratif, ikon, teks besar (24px ke atas).
- Palm di atas Sand: sekitar 4:1, **tidak untuk teks kecil**. Pakai untuk ikon, garis, badge dengan teks besar atau teks gelap.

## 3. Tipografi

- **Heading:** Cormorant Garamond, bobot 500 dan 600. Fallback `Georgia, serif`.
- **Body/UI:** Plus Jakarta Sans, bobot 400, 500, 600. Fallback `system-ui, sans-serif`.
- Muat lewat Google Fonts `display=swap`, hanya bobot yang dipakai (preconnect, subset latin). Pertimbangkan self-host pada tahap optimasi.

| Gaya             | Font          | Ukuran (desktop / mobile)     | Line-height | Catatan                                                                           |
| ---------------- | ------------- | ----------------------------- | ----------- | --------------------------------------------------------------------------------- |
| Display (hero)   | Cormorant 500 | 88px / 48px                   | 1.0         | Tracking normal                                                                   |
| H1               | Cormorant 500 | 64px / 40px                   | 1.05        |                                                                                   |
| H2               | Cormorant 500 | 40px / 30px                   | 1.1         |                                                                                   |
| H3 (judul kartu) | Cormorant 500 | 26px / 22px                   | 1.2         |                                                                                   |
| Body             | Jakarta 400   | 17px / 16px                   | 1.7         |                                                                                   |
| Body kecil       | Jakarta 400   | 14px                          | 1.6         | warna `ink-soft`                                                                  |
| Eyebrow          | Jakarta 600   | 13px (11px untuk label kecil) | 1.4         | HURUF KAPITAL, letter-spacing `.24em` (`.22em` untuk label kecil), warna `lagoon` |
| Tombol           | Jakarta 600   | 16px                          | 1           |                                                                                   |

Skala fluid disarankan memakai `clamp()` agar tidak perlu banyak breakpoint.

## 4. Bentuk dan ruang

- **Radius:** kartu dan panel `4px`; tombol **pill** (`999px`); input `8px`.
- **Bentuk khas (arch):** foto dan kartu villa memakai lengkung atas `border-radius: 100px 100px 4px 4px` (pada lebar kecil gunakan `rounded-t-full` setara setengah lebar). Gunakan konsisten pada thumbnail villa, kartu gallery, dan foto "Our Story".
- **Garis:** `1px solid dune`. Pemisah antar-section: garis tipis atau jarak, bukan blok warna tebal.
- **Spacing:** basis 4px; skala 4, 8, 12, 16, 24, 32, 48, 72, 96. Padding section desktop `72px 80px`, mobile `48px 20px`. Jarak antar-section besar (72 sampai 96px).
- **Shadow:** hampir tidak ada. Jika perlu, satu level lembut (`0 8px 24px rgba(43,38,34,.08)`) untuk elemen mengambang (bar harga lengket, dropdown).
- **Layout:** max-width konten 1280px, grid 12 kolom, ritme bergantian: section penuh lebar dengan grid asimetris, hindari barisan kartu seragam tanpa jeda.

## 5. Komponen

### Tombol 3 jalur booking

| Jalur                            | Gaya     | Spesifikasi                                                                                                                                                                                                                                           |
| -------------------------------- | -------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1. Pesan Langsung (web)          | Primer   | Latar `clay-dark`, teks putih, pill, tinggi 52px, padding horizontal 36px, Jakarta 600/16px. Boleh ada badge kecil (mis. "Hemat 5%") di bawahnya. **Nilai diskon bukan hardcode**: dibaca dari pengaturan admin, dan badge disembunyikan jika kosong. |
| 2. Tanya via WhatsApp            | Sekunder | Transparan, border `1.5px lagoon`, teks `lagoon`, pill, tinggi 52px, padding 32px                                                                                                                                                                     |
| 3. Lihat di Booking.com / Airbnb | Tersier  | Tautan teks `ink` bergaris bawah, 15px. Nama platform dinamis dari data unit.                                                                                                                                                                         |

Hierarki visual harus jelas: primer paling menonjol, sekunder jelas, tersier tidak bersaing. Tombol yang tidak aktif untuk sebuah unit tidak ditampilkan. Semua tombol memakai elemen `<button>`/`<a>` asli, target sentuh minimal 44px, fokus terlihat (outline 2px lagoon, offset 2px).

### Kartu villa

Foto arch di atas, nama (Cormorant H3), baris info ringkas (kamar, kapasitas) dengan ikon garis tipis, harga mulai dari "per malam", tautan "Lihat detail". Tanpa border tebal, tanpa shadow berat. Hover: foto zoom `scale(1.04)` 600ms.

### Eyebrow + Judul section

Eyebrow kapital lagoon di atas, judul Cormorant di bawahnya, deskripsi pendek `ink-soft` maks 60 karakter per baris (lebar sekitar 60ch).

### Form dan input

Label di atas input, input tinggi 48px, border `dune`, fokus border `lagoon`. Pesan error teks `#B3261E` dengan ikon, jangan hanya warna. Kalender tanggal: tanggal terisi dicoret dan diredupkan, rentang terpilih memakai `clay-dark` dengan teks putih.

### Badge dan status

Pill kecil 12px. Status booking: pending (dune/ink), paid atau confirmed (palm gelap + teks putih, atau latar palm 15% dengan teks ink), expired/cancelled (ink-soft). Jangan mengandalkan warna saja, sertakan teks.

### Navbar dan footer

Navbar transparan di atas hero (teks putih), berubah ke latar `sand` dengan garis `dune` setelah scroll. Switcher bahasa ID | EN. CTA "Pesan" tetap terlihat. Footer latar `ink`, teks `sand`, tautan Terms, Privacy, Cancellation, kontak, sosmed.

### Bar harga lengket (detail villa)

Desktop: panel di kolom kanan, lengket. Mobile: bar bawah tetap dengan harga dan tombol "Cek ketersediaan".

## 6. Foto dan media

Arah foto (ganti dengan foto asli client):

1. Golden hour di kolam, air dan langit menyatu dengan palet.
2. Detail tekstur: rotan, alang-alang, batu paras, linen.
3. Daun palem dan taman, bayangan daun di dinding.
4. Sarapan di teras, warna hangat, cahaya lembut, tanpa orang berlebihan.
5. Senja dan lampu kuning hangat.
6. Garis pantai: pasir dan laut redup, bukan biru jenuh.

Aturan teknis: WebP/AVIF, `width` dan `height` eksplisit, `srcset`/`sizes`, blur atau warna dominan sebagai placeholder, gambar LCP tidak lazy-load, overlay gradient gelap pada hero agar teks lolos kontras.

## 7. Motion (motion-v)

- Hanya fade-in dan slide ringan (8 sampai 16px) saat masuk viewport, `once: true`; hover zoom foto ringan.
- Durasi 300 sampai 800ms, easing lembut (`easeOut`). Animasikan `opacity` dan `transform` saja.
- Parallax sangat tipis pada hero, dimatikan saat `prefers-reduced-motion`.
- Tidak ada animasi yang menunda terbacanya konten atau memblokir interaksi.

## 8. Aksen dekoratif

Garis tipis daun palem (SVG satu garis, warna `palm` atau `dune`) sebagai pemisah atau sudut kartu; tekstur anyaman **sangat halus** (opacity di bawah 6%) hanya pada latar tertentu. Ikon: satu set garis tipis konsisten (lucide, stroke 1.5). **Tanpa emoji**, tanpa gradient dekoratif, tanpa kartu dengan garis tepi kiri berwarna.

## 9. Aksesibilitas

Kontras teks minimal 4.5:1 (3:1 untuk teks 24px ke atas), fokus keyboard terlihat, `alt` foto dari data admin dua bahasa, label form asli, `aria-label` pada tombol ikon, hormati `prefers-reduced-motion`, tidak ada informasi yang hanya dibedakan warna.

## 10. Implementasi Tailwind v4

```css
@import 'tailwindcss';

@theme {
    --color-sand: #faf6ef;
    --color-ink: #2b2622;
    --color-ink-soft: #5a5148;
    --color-clay: #c2673f;
    --color-clay-dark: #a8552f;
    --color-lagoon: #2f6f73;
    --color-palm: #6b7f5e;
    --color-dune: #e8dfd0;
    --color-mist: #a9bfc0;

    --font-display: 'Cormorant Garamond', Georgia, serif;
    --font-sans: 'Plus Jakarta Sans', system-ui, sans-serif;

    --radius-card: 4px;
    --radius-input: 8px;
}
```

Petakan token shadcn-vue (`--primary`, `--primary-foreground`, `--secondary`, `--muted`, `--border`, `--ring`, `--background`, `--foreground`, `--radius`) ke token di atas: `primary` = clay-dark, `primary-foreground` = putih, `secondary` = lagoon, `background` = sand, `foreground` = ink, `border` = dune, `ring` = lagoon, `muted-foreground` = ink-soft.

## 11. Panel admin (Filament)

Tema admin memakai palet yang sama agar terasa satu merek: warna primer Filament = Clay Dark, warna `info` = Lagoon, `success` = Palm (gelap untuk kontras), `gray` = skala hangat dari Ink/Dune. Font Plus Jakarta Sans. Admin tidak perlu arch atau animasi; prioritasnya keterbacaan data. Chart memakai palet: lagoon, clay-dark, palm, mist, dune.

## 12. Jangan

- Warna atau font di luar dokumen ini.
- Biru jenuh ala template travel, gradient ungu, kartu seragam tanpa ritme.
- Foto stok generik berlebihan; semua foto utama berasal dari admin.
- Teks panjang di atas foto tanpa overlay.
- Mengubah gaya tombol 3 jalur sehingga hierarkinya hilang.
