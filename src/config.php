<?php

return [
    'db' => [
        'driver' => 'sqlite',
        'database' => __DIR__ . '/../data/app.db',
    ],
    'csv' => [
        'path' => __DIR__ . '/../data/dataset.txt',
        'delimiter' => ',',
    ],
    'app' => [
        'default_page_size' => 20,
        'max_page_size' => 100,
    ],
];