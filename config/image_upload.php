<?php

return [
    'disk' => 'public',
    'temp_path' => 'temp',
    'path' => 'images',
    'default_size' => 'large',
    'max_file_size' => 2048, // KB
    'thumbnails' => [
        'small' => ['width' => 150, 'height' => 200],
        'medium' => ['width' => 300, 'height' => 400],
        'large' => ['width' => 600, 'height' => 800],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Directory
    |--------------------------------------------------------------------------
    |
    */

    'directory' => [
        'profile_image' => 'profile',
    ]
];
