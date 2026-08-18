<?php
return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'daily_it_tasks',
        'user' => 'dbuser',
        'pass' => 'dbpass',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'url' => 'http://localhost',
        'upload_max_size' => 10 * 1024 * 1024, // bytes (10 MB)
        'allowed_mimes' => ['image/jpeg','image/png','image/gif','application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'session_timeout' => 1800, // seconds
    ],
];
