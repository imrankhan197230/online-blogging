<?php
/*
 * Copy this file to config.local.php and fill in your own values.
 * config.local.php is read automatically and must never be shared.
 *
 * For Gmail you need an "App password" (Google Account > Security >
 * 2-Step Verification > App passwords). Do NOT reuse the old password that used
 * to be hard-coded in the source - it has to be revoked.
 */
return [
    // 'db' => ['name' => 'online_blogging', 'pass' => ''],
    // 'base_url' => 'http://localhost/online-blogging',
    'smtp' => [
        'username' => 'your-address@gmail.com',
        'password' => 'your-new-google-app-password',
    ],
];
