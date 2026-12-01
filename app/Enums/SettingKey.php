<?php

declare(strict_types=1);

namespace App\Enums;

enum SettingKey: string
{
    case WhatsappNumber = 'whatsapp_number';
    case WhatsappMessage = 'whatsapp_message';
    case BadgeSavings = 'badge_savings';
    case InstagramUrl = 'instagram_url';
    case FacebookUrl = 'facebook_url';
    case TiktokUrl = 'tiktok_url';
    case Limit = 'limit';

    /**
     * @return list<self>
     */
    public static function publicKeys(): array
    {
        return [
            self::WhatsappNumber,
            self::WhatsappMessage,
            self::BadgeSavings,
            self::InstagramUrl,
            self::FacebookUrl,
            self::TiktokUrl,
        ];
    }

    public function isTranslatedText(): bool
    {
        return ! in_array($this, [self::WhatsappNumber, self::Limit], true)
            && ! $this->isUrl();
    }

    public function isUrl(): bool
    {
        return in_array($this, [self::InstagramUrl, self::FacebookUrl, self::TiktokUrl], true);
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
            self::InstagramUrl => '',
            self::FacebookUrl => '',
            self::TiktokUrl => '',
        };
    }
}
