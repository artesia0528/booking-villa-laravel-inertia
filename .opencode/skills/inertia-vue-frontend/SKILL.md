---
name: inertia-vue-frontend
description: Frontend publik dengan Inertia, Vue 3, TypeScript, shadcn-vue, Tailwind v4 (halaman home, daftar villa, detail villa, gallery, checkout, My Bookings, kalender, form). Gunakan setiap kali membuat atau mengubah halaman, layout, komponen Vue, controller Inertia, form, atau SSR di sisi publik.
license: MIT
---

# Inertia + Vue frontend (sisi publik)

Dasarnya adalah Laravel Vue starter kit. Kodenya milik proyek, ikuti struktur yang sudah ada di `resources/js` (pages, layouts, components). Cek dokumentasi Inertia versi terpasang untuk API form (`useForm`, `<Form>`) dan Wayfinder bila starter kit memakainya.

## Halaman
`Home`, `Villas/Index`, `Villas/Show`, `Gallery`, `Facilities` (pengganti Accommodation), `About` (Our Story), `Contact`, `Faq`, `Legal/{Terms,Privacy,Cancellation}`, `Booking/Checkout`, `Booking/Show`, `Account/Bookings`.

## Struktur
- Controller tipis: validasi (Form Request), panggil Action/Query, kembalikan `Inertia::render` dengan data lewat API Resource, bukan model mentah.
- Kirim hanya field yang dipakai halaman. Gunakan deferred/lazy props untuk data berat (kalender ketersediaan).
- Props bersama (HandleInertiaRequests): locale, terjemahan UI, settings publik (nomor WA, sosmed), user.
- Komponen reusable di `components/villa/` (VillaCard, GalleryGrid, AvailabilityCalendar, PriceSummary, BookingMethodPicker, LanguageSwitcher).
- Gunakan komponen shadcn-vue (`npx shadcn-vue@latest add ...`) lalu bungkus, jangan memodifikasi besar-besaran.

## Alur booking di UI
1. Detail villa: pilih tanggal dan tamu, panggil endpoint `quote` (harga dari server), tampilkan ringkasan.
2. `BookingMethodPicker` menampilkan hanya metode yang aktif untuk unit: web, WhatsApp, platform luar.
3. Web: login/register **dimintakan saat checkout**, bukan di awal. Setelah login, kembali ke checkout dengan state tanggal tetap.
4. WhatsApp: tautan `https://wa.me/<nomor>?text=<pesan ter-encode>` berisi nama unit, tanggal, jumlah tamu, bahasa sesuai locale.
5. Platform luar: buka `external_url` di tab baru dengan `rel="noopener noreferrer"`.
6. Checkout: tampilkan hitung mundur dari `expires_at`, nonaktifkan tombol saat submit, kirim idempotency key per sesi checkout.
7. Error `UnitNotAvailable` tampil sebagai pesan form yang ramah, kalender dimuat ulang.

## Aturan
- Tidak ada string hardcode: pakai `t('...')` (lihat `bilingual-content`).
- Jangan menghitung harga atau ketersediaan final di klien.
- Tanggal: kirim ISO `YYYY-MM-DD`, tanpa zona waktu; zona waktu aplikasi `Asia/Jakarta` atau sesuai lokasi properti.
- Aksesibilitas: label form, fokus terlihat, kontras cukup, alt text pada foto (dari data admin, 2 bahasa).
- SEO: `<Head>` per halaman (title, description, og:image, hreflang). Aktifkan Inertia SSR setelah halaman utama stabil, uji `npm run build` + SSR build.
- Jangan impor apa pun dari Filament ke bundel Vue.
- Uji dengan Pest feature test (`assertInertia`) dan, bila ada, browser test untuk alur checkout.
