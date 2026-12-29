<?php

use App\Models\User;

return [
    'accounts' => [
        'admin' => [
            'name' => "Doctor's Room Admin",
            'email' => env('ADMIN_EMAIL', 'admin@doctorsroom.com'),
            'password' => env('ADMIN_PASSWORD'),
            'role' => User::ROLE_ADMIN,
        ],
        'superadmin' => [
            'name' => "Doctor's Room Superadmin",
            'email' => env('SUPERADMIN_EMAIL', 'crepindale@gmail.com'),
            'password' => env('SUPERADMIN_PASSWORD'),
            'role' => User::ROLE_SUPERADMIN,
        ],
    ],
];
