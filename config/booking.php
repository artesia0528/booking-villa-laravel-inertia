<?php

return [
    'hold_minutes' => (int) env('BOOKING_HOLD_MINUTES', 35),
    'invoice_minutes' => (int) env('BOOKING_INVOICE_MINUTES', 30),
    'timezone' => env('BOOKING_TIMEZONE', 'Asia/Jakarta'),
    'web_checkout_enabled' => env('BOOKING_WEB_CHECKOUT_ENABLED', false),
    'currency' => env('BOOKING_CURRENCY', 'IDR'),
    'weekend_nights' => array_map(
        'intval',
        array_filter(explode(',', (string) env('BOOKING_WEEKEND_NIGHTS', '5,6'))),
    ),
];
