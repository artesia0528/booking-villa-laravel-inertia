---
name: villa-booking-engine
description: Logika ketersediaan dan pembuatan booking yang aman dari double booking dan race condition (transaction, lockForUpdate, booking_nights unique constraint, expiry, test konkurensi). WAJIB dimuat setiap kali menyentuh pembuatan booking, kalender ketersediaan, blokir tanggal, pembatalan, kedaluwarsa booking, input booking manual oleh staff, atau pengecekan tanggal tersedia.
license: MIT
---

# Booking engine

## Prinsip
1. Satu pintu: `App\Actions\CreateBooking`. Web, admin/staff (WhatsApp), dan jalur lain memanggil action yang sama.
2. Cek ketersediaan dan simpan dalam satu transaksi, setelah `lockForUpdate()` pada baris unit.
3. Database ikut menjaga lewat tabel `booking_nights` dengan unique constraint.
4. UI hanya kenyamanan. Keputusan akhir selalu di server.

Kode lengkap ada di `references/create-booking.md`. Baca file itu sebelum menulis atau mengubah action.

## Tabel pendukung

```php
Schema::create('booking_nights', function (Blueprint $t) {
    $t->id();
    $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
    $t->foreignId('unit_id')->constrained();
    $t->date('night');
    $t->unsignedInteger('slot')->default(1); // 1..units.quantity
    $t->unique(['unit_id', 'night', 'slot']);
});

Schema::create('blocked_dates', function (Blueprint $t) {
    $t->id();
    $t->foreignId('unit_id')->constrained()->cascadeOnDelete();
    $t->date('start_date');
    $t->date('end_date'); // eksklusif
    $t->string('source')->default('manual'); // manual | ical:airbnb | ...
    $t->string('note')->nullable();
    $t->index(['unit_id', 'start_date', 'end_date']);
});
```

## Aturan ketersediaan
Tersedia = `quantity` - booking yang tumpang tindih - blokir tanggal.

Overlap: `existing.check_in < new.check_out AND existing.check_out > new.check_in`. Hari check-out boleh sama dengan check-in tamu berikutnya.

Booking yang dihitung: status `paid`, `confirmed`, atau `pending` yang `expires_at > now()`. Booking `pending` yang sudah lewat `expires_at` tidak dihitung walau scheduler belum jalan.

Hybrid (induk/anak): booking induk memblokir semua anak, booking anak memblokir induk. Saat mengunci banyak baris, urutkan `orderBy('id')` agar tidak deadlock.

## Status
`pending -> paid -> confirmed`; cabang: `expired`, `cancelled`, `needs_review`. Saat `expired` atau `cancelled`, hapus baris `booking_nights` booking itu dalam transaksi yang sama dengan perubahan status. Buat method di model (`markAsPaid`, `markAsExpired`, `cancel`) agar logika tidak tersebar.

## Masa tahan slot
Invoice Xendit berlaku 30 menit, `bookings.expires_at` = 35 menit supaya callback yang telat masih menemukan slot. Konstanta ada di `config/booking.php`.

## Expiry
`Schedule::command('bookings:expire')->everyMinute()` mengubah pending kedaluwarsa menjadi `expired` dan membebaskan `booking_nights`. Ini perapian, bukan penjaga utama.

## Error handling
Lempar `UnitNotAvailableException`. Controller mengubahnya menjadi validation error Inertia dengan pesan 2 bahasa. Tangkap juga `UniqueConstraintViolationException` dari `booking_nights` dan perlakukan sama.

## Test wajib (Pest)
- Dua booking tanggal sama pada unit `quantity = 1`: tepat satu berhasil. Gunakan `Concurrency::run()` atau beberapa proses, bukan dua panggilan berurutan.
- Check-out hari H dan check-in hari H berhasil.
- Booking pending kedaluwarsa tidak menghalangi booking baru.
- `quantity = 3`: booking ke-4 pada malam yang sama gagal.
- Blokir tanggal menolak booking.
- Webhook paid dua kali tidak menggandakan efek.
Jalankan test konkurensi di MySQL/PostgreSQL, bukan SQLite in-memory.

## Jangan
- Jangan mengecek ketersediaan di controller lalu membuat booking di luar transaksi.
- Jangan membuat booking lewat `Booking::create()` di luar action.
- Jangan memakai cache sebagai sumber kebenaran ketersediaan.
