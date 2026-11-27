---
name: villa-domain-model
description: Skema database dan model Eloquent untuk website villa yang adaptif (Property, Unit, Rooms, rate rules, addons, bookings). Gunakan skill ini setiap kali membuat atau mengubah migration, model, relasi, harga, kapasitas, atau menambah jenis akomodasi baru (villa, kamar, bungalow), walau pengguna tidak menyebut kata "skema".
license: MIT
---

# Domain model villa

Konsep inti: **Unit** adalah satu-satunya hal yang dipesan dan dihitung ketersediaannya. Kata "villa" atau "kamar" hanya nilai `type`. Rooms hanya informasi tampilan.

```
Property -> Unit (bookable) -> UnitRoom (info saja)
```

## Tabel

`properties`: id, name (translatable), slug, address, lat, lng, whatsapp_number, contact fields.

`units`:
- property_id, parent_id (nullable, untuk hybrid), type (string: villa|room|bungalow, jangan enum DB)
- name, description (translatable JSON), slug (unik)
- quantity (default 1), bedrooms, bathrooms, max_guests, min_stay (default 1)
- base_price (integer rupiah/malam), extra_guest_fee, cleaning_fee
- allow_web_booking, allow_whatsapp, external_url (nullable), ical_import_url, ical_export_token
- is_active, sort_order

`unit_rooms`: unit_id, name (translatable), bed_type, sort_order. Foto lewat Media Library.

`rate_rules`: unit_id, start_date, end_date, day_type (all|weekday|weekend), price, priority. Rule dengan priority tertinggi menang.

`addons` dan `booking_addons`: layanan tambahan (sarapan, antar-jemput) dengan harga dan basis (per booking/per malam/per tamu).

`bookings`: code (unik, untuk Xendit external_id), unit_id, user_id (nullable untuk input staff), guest_name, guest_email, guest_phone, check_in, check_out, nights, guests, quantity, source (web|whatsapp|external|manual), status (pending|paid|confirmed|cancelled|expired|needs_review), subtotal, total, expires_at, paid_at, xendit_invoice_id, xendit_payload (json), notes.

`booking_nights`, `blocked_dates`: lihat skill `villa-booking-engine`.

## Aturan
- Uang: integer rupiah. Jangan float. Format hanya di lapisan tampilan.
- Tanggal: `check_in` inklusif, `check_out` eksklusif. `nights = check_out - check_in`.
- Teks tampil ke tamu memakai `spatie/laravel-translatable` (lihat `bilingual-content`).
- Foto memakai Spatie Media Library dengan koleksi `gallery` dan `cover`, konversi WebP.
- Index wajib: `bookings(unit_id, check_in, check_out)`, `bookings(status, expires_at)`, `units(slug)`.
- Gunakan backed enum PHP untuk `status`, `source`, dan `type` di kode, simpan sebagai string.
- UI MVP hanya mendukung villa utuh, tetapi kolom `quantity`, `parent_id`, `type` selalu ada.

## Harga
Hitung per malam: cari rate rule paling prioritas yang cocok dengan tanggal dan jenis hari, jika tidak ada pakai `base_price`. Letakkan di class `PriceCalculator` yang bisa dites, bukan di controller atau Vue. Frontend hanya menampilkan hasil endpoint `quote`; jangan menghitung ulang harga di klien.
