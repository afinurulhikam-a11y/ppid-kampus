<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Google reCAPTCHA v3
    |--------------------------------------------------------------------------
    |
    | Penyaring bot untuk formulir publik. Selama 'secret' masih kosong,
    | pemeriksaan reCAPTCHA dilewati sepenuhnya sehingga formulir tetap bisa
    | dipakai - berguna saat pengembangan lokal dan saat kunci belum sempat
    | diisi ketika deploy. Batas laju kiriman di routes/web.php tetap berlaku
    | apa pun keadaannya.
    |
    | reCAPTCHA v3 memberi skor 0.0 (kemungkinan bot) sampai 1.0 (kemungkinan
    | manusia). Naikkan min_score bila spam masih lolos, turunkan bila ada
    | pemohon asli yang tertolak.
    |
    */

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret' => env('RECAPTCHA_SECRET'),
        'min_score' => (float) env('RECAPTCHA_MIN_SCORE', 0.5),
    ],

];
