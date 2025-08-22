<?php

// Database configuration
return [
    'database' => [
        'driver' => 'sqlite',
        'database' => __DIR__ . '/../database/ogsm.sqlite',
        'prefix' => '',
    ],
    'jwt' => [
        'secret' => 'your_jwt_secret_key_here', // Change this to a secure random string in production
        'algorithm' => 'HS256',
        'expiration' => 3600, // 1 hour
    ],
];
