<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Default Cloud Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Many applications store files both locally and in the cloud. For this
    | reason, you may specify a default "cloud" driver here. This driver
    | will be bound as the Cloud disk implementation in the container.
    |
    */

    'cloud' => env('FILESYSTEM_CLOUD', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
        ],
        'depositoImagen' => [
            'driver' => 'local',
            'root' => storage_path('app/public/img/depositoImagen'),
            'url' => env('APP_URL').'/storage/app/public/img/depositoImagen',
            'visibility' => 'public',
        ],
        'fraccionamiento' => [
            'driver' => 'local',
            'root' => storage_path('app/public/fraccionamiento'),
            'url' => env('APP_URL').'/storage/app/public/fraccionamiento',
            'visibility' => 'public',
        ],
        'fraccionamiento-resolucion' => [
            'driver' => 'local',
            'root' => storage_path('app/public/fraccionamiento/resoluciones'),
            'url' => env('APP_URL').'/storage/app/public/fraccionamiento/resoluciones',
            'visibility' => 'public',
        ],
        'fraccionamiento-solicitud' => [
            'driver' => 'local',
            'root' => storage_path('app/public/fraccionamiento/solicitudes'),
            'url' => env('APP_URL').'/storage/app/public/fraccionamiento/solicitudes',
            'visibility' => 'public',
        ],
        'temp' => [
            'driver' => 'local',
            'root' => storage_path('app/public/temp'),
            'url' => env('APP_URL').'/storage/app/public/temp',
            'visibility' => 'public',
        ],
        'temp1' => [
            'driver' => 'local',
            'root' => storage_path('app/public/temp1'),
            'url' => env('APP_URL').'/storage/app/public/temp1',
            'visibility' => 'public',
        ],
        'frac' => [
            'driver' => 'local',
            'root' => '\\\\172.22.0.9\\e$\\APPS\\REPOSITORIO\\FRACCIONAMIENTO_ONLINE\\',
            'url' => '\\\\172.22.0.9\\e$\\APPS\\REPOSITORIO\\FRACCIONAMIENTO_ONLINE\\',
            'visibility' => 'public',
        ],
    ],

];
