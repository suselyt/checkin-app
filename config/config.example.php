<?php

declare(strict_types=1);

/*
 * Copy this file to config/config.php and fill in the real values.
 * config/config.php is ignored by Git and must never be committed.
 */

return [
    'app' => [
        // UI name and timezone live only here, not in the settings table.
        'name' => 'Registro de Asistencia',
        'timezone' => 'America/Matamoros',
        'debug' => false,
    ],

    'db' => [
        // InfinityFree: use the MySQL host shown in the control panel
        // (usually something like sqlXXX.infinityfree.com), not "localhost".
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'check_in',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],

    'session' => [
        'name' => 'checkin_session',
        'idle_timeout' => 1800,
        'kiosk_idle_timeout' => 60,
    ],

    'uploads' => [
        'max_bytes' => 3 * 1024 * 1024,
        'photo_dir' => dirname(__DIR__) . '/storage/photos',
    ],

    'security' => [
        'login_max_attempts' => 5,
        'login_window_minutes' => 15,
    ],
];
