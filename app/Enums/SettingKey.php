<?php

declare(strict_types=1);

namespace App\Enums;

enum SettingKey: string
{
    case WhatsappNumber = 'whatsapp_number';
    case Limit = 'limit';
    case WhatsappMessage = 'whatsapp_message';
    case BadgeSavings = 'badge_savings';
    case Terms = 'terms';
    case Privacy = 'privacy';
    case Cancellation = 'cancellation';

    public function isTranslatedText(): bool
    {
        return ! in_array($this, [self::WhatsappNumber, self::Limit], true);
    }

    /**
     * @return array{id: string, en: string}|string
     */
    public function defaultValue(): array|string
    {
        return match ($this) {
            self::WhatsappNumber => '6281234567890',
            self::Limit => '3',
            self::WhatsappMessage => [
                'id' => 'Halo, saya tertarik dengan {{unit}} untuk {{dates}}.',
                'en' => 'Hi, I am interested in {{unit}} for {{dates}}.',
            ],
            self::BadgeSavings => [
                'id' => 'Hemat 15%',
                'en' => 'Save 15%',
            ],
            self::Terms => [
                'id' => 'Syarat dan ketentuan berlaku untuk setiap pemesanan.',
                'en' => 'Terms and conditions apply to every booking.',
            ],
            self::Privacy => [
                'id' => 'Data tamu hanya digunakan untuk keperluan pemesanan.',
                'en' => 'Guest data is used only for booking purposes.',
            ],
            self::Cancellation => [
                'id' => 'Pembatalan mengikuti kebijakan yang berlaku.',
                'en' => 'Cancellations follow the applicable policy.',
            ],
        };
    }
}
