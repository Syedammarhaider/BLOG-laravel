<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your Cloudinary settings. These settings are used
    | to upload images to Cloudinary and generate URLs for displaying them.
    |
    */

    'cloud_name' => env('CLOUDINARY_CLOUD_NAME', 'dtp0iwro0'),

    'api_key' => env('CLOUDINARY_API_KEY', '543965945192267'),

    'api_secret' => env('CLOUDINARY_API_SECRET', 'pOsUTQal0fK4s_W8VgSBcazXOx8'),

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    |
    | You can specify default upload options here.
    |
    */

    'upload' => [
        'folder' => 'blog_images',
        'resource_type' => 'auto',
        'overwrite' => false,
        'quality' => 'auto',
        'format' => null, // Let Cloudinary choose the best format
    ],

    /*
    |--------------------------------------------------------------------------
    | Transformation Settings
    |--------------------------------------------------------------------------
    |
    | Default transformations for different image sizes.
    |
    */

    'transformations' => [
        'thumbnail' => [
            'width' => 300,
            'height' => 300,
            'crop' => 'fill',
            'gravity' => 'auto',
        ],
        'medium' => [
            'width' => 600,
            'height' => 400,
            'crop' => 'fit',
        ],
        'large' => [
            'width' => 1200,
            'height' => 800,
            'crop' => 'fit',
        ],
    ],
];
