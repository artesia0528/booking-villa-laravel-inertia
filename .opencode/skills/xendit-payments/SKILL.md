---
name: xendit-payments
description: Integrasi pembayaran Xendit untuk booking villa (membuat invoice, webhook idempoten, verifikasi callback token, pembayaran terlambat, refund, status booking). Gunakan setiap kali pekerjaan menyentuh pembayaran, checkout, invoice, webhook, refund, laporan pemasukan, atau kata Xendit.
license: MIT
---

# Xendit payments

Sebelum menulis kode SDK, cek versi `xendit/xendit-php` yang terpasang dan baca dokumentasinya. Nama class dan method SDK berubah antar versi, jangan menebak.

## Alur
1. `CreateBooking` membuat booking `pending` (menahan slot).
2. `CreateXenditInvoice` membuat invoice: `external_id = booking.code`, `amount = booking.total`, `invoice_duration` = 30 menit (1800 detik), `success_redirect_url` dan `failure_redirect_url` ke halaman booking, data customer dari booking.
3. Simpan `xendit_invoice_id` dan `invoice_url`, redirect tamu ke `invoice_url`.
4. Tamu membayar, Xendit memanggil webhook.
5. Webhook mengubah status. Halaman sukses hanya menampilkan status dari database.

## Konfigurasi
`.env`: `XENDIT_SECRET_KEY`, `XENDIT_CALLBACK_TOKEN`. Baca lewat `config/services.php`, jangan `env()` di kode aplikasi. Pisahkan kunci test dan live.

## Webhook
Route di `routes/web.php` atau `routes/api.php`, dikecualikan dari CSRF, dengan rate limit longgar.

```php
public function __invoke(Request $request)
{
    abort_unless(
        hash_equals((string) config('services.xendit.callback_token'), (string) $request->header('x-callback-token')),
        403
    );

    DB::transaction(function () use ($request) {
        $booking = Booking::where('code', $request->input('external_id'))->lockForUpdate()->first();
        if (! $booking) return;

        // Idempoten: simpan id event/pembayaran unik
        if ($booking->status->isFinal() && in_array($request->input('status'), ['PAID', 'SETTLED'])) return;

        match ($request->input('status')) {
            'PAID', 'SETTLED' => $booking->markAsPaid($request->all()),
            'EXPIRED'         => $booking->markAsExpired(),
            default           => null,
        };
    });

    return response()->noContent(); // balas 200 cepat
}
```

Aturan:
- Verifikasi `x-callback-token` dengan `hash_equals`.
- Selalu `lockForUpdate()` pada booking di webhook.
- Webhook bisa datang berulang atau tidak berurutan. Jangan menurunkan status `paid` kembali ke `expired`.
- Jangan pernah menganggap booking lunas dari redirect browser. Opsional: tombol "cek status" yang memanggil API Xendit.
- Simpan payload mentah di `xendit_payload` untuk audit.
- Jangan mencatat secret key atau token ke log.

## Pembayaran masuk setelah booking `expired`
Jika webhook PAID datang untuk booking `expired`: coba aktifkan kembali lewat jalur ketersediaan yang sama (kunci unit, cek slot). Bila slot masih kosong, ubah ke `paid`. Bila sudah terisi, set `needs_review`, buat refund lewat API Xendit, kirim notifikasi ke admin. Jangan diam-diam membuat double booking.

## Pemasukan (laporan)
Hitung pemasukan dari booking berstatus `paid`/`confirmed` memakai `paid_at`, bukan `created_at`. Booking dari WhatsApp/manual dicatat dengan `source` dan field pembayaran manual (metode, jumlah) agar muncul di laporan.

## Test
- Webhook tanpa token: 403.
- Webhook PAID dua kali: efek sekali.
- PAID setelah expired: jalur reaktivasi dan jalur `needs_review`.
- Gunakan `Http::fake()` untuk panggilan ke Xendit, jangan panggil API sungguhan di test.
