<?php

return [
    'portal_paths' => [
        'super_admin' => env('SUPERADMIN_LOGIN_PATH', 'superadmin'),
        'admin'       => env('ADMIN_LOGIN_PATH', 'admin'),
    ],

    'portal_allowed_ips' => env('PORTAL_ALLOWED_IPS', ''),
    'two_factor_roles' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('TWO_FACTOR_REQUIRED_ROLES', 'super_admin'))
    ))),

    'pembayaran' => [
        'bank'      => env('PAY_BANK', 'BCA'),
        'rekening'  => env('PAY_REKENING', ''),
        'atas_nama' => env('PAY_ATAS_NAMA', ''),
        'batas_jam' => (int) env('PAY_BATAS_JAM', 24),
    ],

    'two_factor_email_roles' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('TWO_FACTOR_EMAIL_ROLES', 'user,admin,super_admin'))
    ))),

    'seed' => [
        'superadmin' => [
            'email'    => env('SEED_SUPERADMIN_EMAIL', 'superadmin@kios.test'),
            'password' => env('SEED_SUPERADMIN_PASSWORD'),
        ],
        'admin' => [
            'email'    => env('SEED_ADMIN_EMAIL', 'admin@kios.test'),
            'password' => env('SEED_ADMIN_PASSWORD'),
        ],
        'user' => [
            'email'    => env('SEED_USER_EMAIL', 'user@kios.test'),
            'password' => env('SEED_USER_PASSWORD'),
        ],
    ],
    'idle_minutes' => (int) env('IDLE_TIMEOUT_MINUTES', 15),
];
