<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Number Format Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk format angka, mata uang, dan format numerik lainnya
    | yang digunakan dalam aplikasi WMS.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Currency Format
    |--------------------------------------------------------------------------
    |
    | Format mata uang yang digunakan dalam aplikasi
    |
    */
    'currency' => [
        'symbol' => 'Rp',
        'position' => 'before', // 'before' atau 'after'
        'decimal_separator' => ',',
        'thousands_separator' => '.',
        'decimal_places' => 0,
        'show_symbol' => true,
        'show_currency_code' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Number Format
    |--------------------------------------------------------------------------
    |
    | Format angka umum yang digunakan dalam aplikasi
    |
    */
    'number' => [
        'decimal_separator' => ',',
        'thousands_separator' => '.',
        'decimal_places' => 2,
        'min_decimal_places' => 0,
        'max_decimal_places' => 4,
    ],

    /*
    |--------------------------------------------------------------------------
    | Percentage Format
    |--------------------------------------------------------------------------
    |
    | Format persentase yang digunakan dalam aplikasi
    |
    */
    'percentage' => [
        'symbol' => '%',
        'position' => 'after', // 'before' atau 'after'
        'decimal_places' => 2,
        'show_symbol' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Weight Format
    |--------------------------------------------------------------------------
    |
    | Format berat yang digunakan dalam aplikasi
    |
    */
    'weight' => [
        'unit' => 'kg',
        'decimal_places' => 3,
        'show_unit' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Dimension Format
    |--------------------------------------------------------------------------
    |
    | Format dimensi yang digunakan dalam aplikasi
    |
    */
    'dimension' => [
        'unit' => 'cm',
        'decimal_places' => 2,
        'show_unit' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Quantity Format
    |--------------------------------------------------------------------------
    |
    | Format kuantitas yang digunakan dalam aplikasi
    |
    */
    'quantity' => [
        'decimal_places' => 0,
        'show_leading_zeros' => false,
        'min_digits' => 1,
    ],

    /*
    |--------------------------------------------------------------------------
    | Phone Number Format
    |--------------------------------------------------------------------------
    |
    | Format nomor telepon yang digunakan dalam aplikasi
    |
    */
    'phone' => [
        'country_code' => '+62',
        'show_country_code' => true,
        'separator' => ' ',
        'group_size' => 4,
    ],

    /*
    |--------------------------------------------------------------------------
    | Date Format
    |--------------------------------------------------------------------------
    |
    | Format tanggal yang digunakan dalam aplikasi
    |
    */
    'date' => [
        'format' => 'd/m/Y',
        'time_format' => 'H:i:s',
        'datetime_format' => 'd/m/Y H:i:s',
        'timezone' => 'Asia/Jakarta',
    ],

    /*
    |--------------------------------------------------------------------------
    | File Size Format
    |--------------------------------------------------------------------------
    |
    | Format ukuran file yang digunakan dalam aplikasi
    |
    */
    'file_size' => [
        'units' => ['B', 'KB', 'MB', 'GB', 'TB'],
        'decimal_places' => 2,
        'base' => 1024,
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Formats
    |--------------------------------------------------------------------------
    |
    | Format kustom yang dapat digunakan dalam aplikasi
    |
    */
    'custom' => [
        'invoice_number' => [
            'prefix' => 'INV',
            'separator' => '-',
            'year_format' => 'Y',
            'month_format' => 'm',
            'sequence_length' => 6,
            'sequence_padding' => '0',
        ],
        'order_number' => [
            'prefix' => 'ORD',
            'separator' => '-',
            'year_format' => 'Y',
            'month_format' => 'm',
            'sequence_length' => 6,
            'sequence_padding' => '0',
        ],
        'work_order_number' => [
            'prefix' => 'WO',
            'separator' => '-',
            'year_format' => 'Y',
            'month_format' => 'm',
            'sequence_length' => 6,
            'sequence_padding' => '0',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Locale Specific Formats
    |--------------------------------------------------------------------------
    |
    | Format yang spesifik untuk locale tertentu
    |
    */
    'locale' => [
        'id' => [
            'currency' => [
                'symbol' => 'Rp',
                'position' => 'before',
                'decimal_separator' => ',',
                'thousands_separator' => '.',
                'decimal_places' => 0,
            ],
            'number' => [
                'decimal_separator' => ',',
                'thousands_separator' => '.',
                'decimal_places' => 2,
            ],
            'date' => [
                'format' => 'd/m/Y',
                'time_format' => 'H:i:s',
                'datetime_format' => 'd/m/Y H:i:s',
            ],
        ],
        'en' => [
            'currency' => [
                'symbol' => '$',
                'position' => 'before',
                'decimal_separator' => '.',
                'thousands_separator' => ',',
                'decimal_places' => 2,
            ],
            'number' => [
                'decimal_separator' => '.',
                'thousands_separator' => ',',
                'decimal_places' => 2,
            ],
            'date' => [
                'format' => 'm/d/Y',
                'time_format' => 'h:i:s A',
                'datetime_format' => 'm/d/Y h:i:s A',
            ],
        ],
    ],

]; 