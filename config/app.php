<?php

return [

    'name' => env('APP_NAME', 'My Life Ledger'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Riyadh'),
    'locale' => env('APP_LOCALE', 'en'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Life Ledger Specific Settings
    |--------------------------------------------------------------------------
    */
    'ledger' => [
        'entry_types' => [
            'activity'     => ['label' => 'Daily Activity',        'icon' => '📅', 'color' => '#3B82F6'],
            'purchase'     => ['label' => 'Purchase / Expense',    'icon' => '🛒', 'color' => '#F59E0B'],
            'loan_given'   => ['label' => 'Loan Given',            'icon' => '💸', 'color' => '#EF4444'],
            'loan_taken'   => ['label' => 'Loan Taken',            'icon' => '💰', 'color' => '#8B5CF6'],
            'sadaqah'      => ['label' => 'Sadaqah / Donation',    'icon' => '🤲', 'color' => '#10B981'],
            'place'        => ['label' => 'Place Visited',         'icon' => '📍', 'color' => '#06B6D4'],
            'conversation' => ['label' => 'Conversation / Promise','icon' => '🗣️', 'color' => '#F97316'],
            'health'       => ['label' => 'Health Event',          'icon' => '🏥', 'color' => '#EC4899'],
            'document'     => ['label' => 'Document / Contract',   'icon' => '📄', 'color' => '#6B7280'],
            'milestone'    => ['label' => 'Milestone / Memory',    'icon' => '🎉', 'color' => '#EAB308'],
            'meeting'      => ['label' => 'Call / Meeting',        'icon' => '📞', 'color' => '#14B8A6'],
            'idea'         => ['label' => 'Idea / Plan',           'icon' => '🧠', 'color' => '#A855F7'],
        ],

        'moods' => [
            'happy'     => ['label' => 'Happy',     'emoji' => '😊'],
            'sad'       => ['label' => 'Sad',       'emoji' => '😢'],
            'neutral'   => ['label' => 'Neutral',   'emoji' => '😐'],
            'excited'   => ['label' => 'Excited',   'emoji' => '🤩'],
            'stressed'  => ['label' => 'Stressed',  'emoji' => '😰'],
            'grateful'  => ['label' => 'Grateful',  'emoji' => '🙏'],
            'angry'     => ['label' => 'Angry',     'emoji' => '😠'],
            'peaceful'  => ['label' => 'Peaceful',  'emoji' => '😌'],
        ],

        'currencies' => ['SAR', 'USD', 'EUR', 'GBP', 'AED', 'KWD', 'QAR', 'BHD', 'OMR'],
        'default_currency' => 'SAR',

        'max_attachments_per_entry' => 10,
        'max_file_size_mb' => 20,
    ],

];
