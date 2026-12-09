<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Driver
    |--------------------------------------------------------------------------
    |
    | Laravel Intervention Image supports different drivers for image
    | manipulation. You can choose between 'gd' and 'imagick'.
    | GD is included by default in PHP, while Imagick is more powerful.
    |
    */
    'driver' => env('IMAGE_DRIVER', 'gd'),

    /*
    |--------------------------------------------------------------------------
    | Image Storage
    |--------------------------------------------------------------------------
    |
    | Storage disk and root directory for image storage
    |
    */
    'disk' => 'public',
    'root_directory' => 'storage/app/public',

    /*
    |--------------------------------------------------------------------------
    | Image Size Presets
    |--------------------------------------------------------------------------
    |
    | Define common image sizes used throughout the application
    |
    */
    'sizes' => [
        'thumbnail'        => ['width' => 300, 'height' => 300, 'mode' => 'crop'],
        'medium'           => ['width' => 600, 'height' => 400, 'mode' => 'resize'],
        'large'            => ['width' => 1200, 'height' => 800, 'mode' => 'resize'],
        'portfolio_gallery' => ['width' => 800, 'height' => 600, 'mode' => 'resize'],
        'blog_featured'    => ['width' => 1200, 'height' => 630, 'mode' => 'resize'],
        'hero_banner'      => ['width' => 1920, 'height' => 1080, 'mode' => 'resize'],
        'service_icon'     => ['width' => 300, 'height' => 300, 'mode' => 'crop'],
        'team_member'      => ['width' => 400, 'height' => 500, 'mode' => 'resize'],
        'testimonial_avatar' => ['width' => 120, 'height' => 120, 'mode' => 'crop'],
        'brand_logo'       => ['width' => 300, 'height' => 150, 'mode' => 'resize'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Validation
    |--------------------------------------------------------------------------
    |
    | Image upload constraints and validation rules
    |
    */
    'validation' => [
        'max_size_kb' => 5120, // 5MB in KB
        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
        ],
        'allowed_extensions' => [
            'jpg',
            'jpeg',
            'png',
            'gif',
            'webp',
            'svg',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Quality
    |--------------------------------------------------------------------------
    |
    | Default quality settings for image compression
    |
    */
    'quality' => [
        'default' => 80,
        'thumbnail' => 85,
        'featured' => 85,
        'original' => 90,
    ],

    /*
    |--------------------------------------------------------------------------
    | Folder Paths
    |--------------------------------------------------------------------------
    |
    | Storage folder structure for different types of images
    |
    */
    'folders' => [
        'blogs' => 'blogs',
        'portfolio' => 'portfolio',
        'portfolio_thumbnails' => 'portfolio/thumbnails',
        'portfolio_gallery' => 'portfolio/gallery',
        'services' => 'services',
        'team' => 'team',
        'testimonials' => 'testimonials',
        'brands' => 'brands',
        'case_studies' => 'case-studies',
        'settings' => 'settings',
        'ckeditor' => 'ckeditor',
    ],
];
