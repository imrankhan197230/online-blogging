<?php
/*
 * Central application configuration.
 *
 * Defaults are for a local XAMPP/Laragon setup. Anything can be overridden with
 * environment variables, or - for secrets such as the SMTP password - by creating
 * require/config.local.php (see config.local.sample.php). config.local.php must
 * NOT be shared or committed.
 */

$app_config = [
    'db' => [
        'host' => getenv('BLOG_DB_HOST') !== false ? getenv('BLOG_DB_HOST') : 'localhost',
        'user' => getenv('BLOG_DB_USER') !== false ? getenv('BLOG_DB_USER') : 'root',
        'pass' => getenv('BLOG_DB_PASS') !== false ? getenv('BLOG_DB_PASS') : '',
        'name' => getenv('BLOG_DB_NAME') !== false ? getenv('BLOG_DB_NAME') : 'online_blogging',
    ],

    // Public URL of the application root (no trailing slash). Used to build the
    // password reset link in e-mails; it is deliberately NOT taken from the
    // request's Host header.
    'base_url' => getenv('BLOG_BASE_URL') !== false
        ? rtrim(getenv('BLOG_BASE_URL'), '/')
        : 'http://localhost/online-blogging',

    'smtp' => [
        'host'      => 'smtp.gmail.com',
        'port'      => 587,
        'username'  => getenv('BLOG_SMTP_USER') !== false ? getenv('BLOG_SMTP_USER') : '',
        'password'  => getenv('BLOG_SMTP_PASS') !== false ? getenv('BLOG_SMTP_PASS') : '',
        'from_name' => 'Online Blogging Application',
    ],
];

if (is_file(__DIR__ . '/config.local.php')) {
    $local_config = require __DIR__ . '/config.local.php';
    if (is_array($local_config)) {
        $app_config = array_replace_recursive($app_config, $local_config);
    }
}

return $app_config;
