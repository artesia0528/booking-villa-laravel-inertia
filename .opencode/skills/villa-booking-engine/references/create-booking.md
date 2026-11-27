# Referensi: CreateBooking

Sesuaikan nama field dengan migration proyek. Struktur ini yang harus dipertahankan.

```php
<?php

namespace App\Actions;

use App\Exceptions\UnitNotAvailableException;
use App\Models\{BlockedDate, Booking, BookingNight, Unit};
use Carbon\CarbonInterface;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateBooking
{
    public function execute(Unit $unit, CarbonInterface $in, CarbonInterface $out, array $data): Booking
    {
        return DB::transaction(function () use ($unit, $in, $out, $data) {
            // 1. Kunci unit (dan anak/induknya bila hybrid, urut id)
            $unit = Unit::whereKey($unit->id)->lockForUpdate()->firstOrFail();

            $this->assertRules($unit, $in, $out, $data); // min_stay, max_guests, is_active

            $qty = $data['quantity'] ?? 1;

            // 2. Blokir manual / iCal
            $blocked = BlockedDate::where('unit_id', $unit->id)
                ->where('start_date', '<', $out)
                ->where('end_date', '>', $in)
                ->exists();

            if ($blocked) {
                throw new UnitNotAvailableException();
            }

            // 3. Booking yang tumpang tindih
            $taken = Booking::where('unit_id', $unit->id)
                ->where('check_in', '<', $out)
                ->where('check_out', '>', $in)
                ->where(function ($q) {
                    $q->whereIn('status', ['paid', 'confirmed'])
                      ->orWhere(fn ($q) => $q->where('status', 'pending')
                                             ->where('expires_at', '>', now()));
                })
                ->sum('quantity');

            if ($taken + $qty > $unit->quantity) {
                throw new UnitNotAvailableException();
            }

            // 4. Simpan
            $booking = Booking::create([
                'code'       => 'VLA-' . strtoupper(Str::random(8)),
                'unit_id'    => $unit->id,
                'check_in'   => $in,
                'check_out'  => $out,
                'nights'     => $in->diffInDays($out),
                'status'     => 'pending',
                'expires_at' => now()->addMinutes(config('booking.hold_minutes', 35)),
                ...$data,
            ]);

            // 5. Penjaga level database
            try {
                $this->reserveNights($booking, $unit);
            } catch (UniqueConstraintViolationException) {
                throw new UnitNotAvailableException();
            }

            return $booking;
        });
    }

    private function reserveNights(Booking $booking, Unit $unit): void
    {
        for ($night = $booking->check_in->copy(); $night < $booking->check_out; $night->addDay()) {
            $used = BookingNight::where('unit_id', $unit->id)->whereDate('night', $night)->pluck('slot');

            for ($i = 0; $i < $booking->quantity; $i++) {
                $slot = collect(range(1, $unit->quantity))->diff($used)->first();
                BookingNight::create([
                    'booking_id' => $booking->id,
                    'unit_id'    => $unit->id,
                    'night'      => $night->toDateString(),
                    'slot'       => $slot,
                ]);
                $used->push($slot);
            }
        }
    }
}
```

Catatan:
- Untuk booking staff (source whatsapp/manual) yang sudah dibayar langsung, kirim `status` dan `expires_at = null` lewat `$data` yang divalidasi, bukan lewat input mentah.
- Pindahkan `reserveNights` ke method model `Booking` bila dipakai juga oleh ekstensi tanggal.
- Perpanjangan atau perubahan tanggal booking: jalankan alur yang sama (kunci, cek, ganti `booking_nights`) di transaksi.
