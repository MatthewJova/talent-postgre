<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Upload Disk
    |--------------------------------------------------------------------------
    |
    | The disk used for file uploads. Should match a disk configured in
    | config/filesystems.php. Defaults to 'local' for development.
    |
    */

    'disk' => env('FILE_UPLOAD_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Storage Base Path
    |--------------------------------------------------------------------------
    |
    | Base path prefix inside the storage disk for all uploads.
    |
    */

    'base_path' => env('FILE_STORAGE_BASE_PATH', 'uploads'),

    /*
    |--------------------------------------------------------------------------
    | Task Submission Uploads
    |--------------------------------------------------------------------------
    |
    | Configuration for student task submission file uploads.
    | Sizes are in kilobytes (KB).
    |
    */

    'task' => [
        'max_size' => env('TASK_MAX_FILE_SIZE', 20480),
        'max_files' => env('TASK_MAX_FILES', 5),
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'xls', 'xlsx', 'zip', 'rar'],
        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'application/pdf',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/x-rar-compressed',
            'application/vnd.rar',
        ],
        'path' => 'tasks',
    ],

    /*
    |--------------------------------------------------------------------------
    | Avatar Uploads
    |--------------------------------------------------------------------------
    |
    | Configuration for user avatar uploads. More restrictive than task uploads.
    | Sizes are in kilobytes (KB).
    |
    */

    'avatar' => [
        'max_size' => env('AVATAR_MAX_FILE_SIZE', 2048),
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
        ],
        'path' => 'avatars',
        'max_width' => 512,
        'max_height' => 512,
        'quality' => 85,
    ],

    /*
    |--------------------------------------------------------------------------
    | Chat Attachment Uploads
    |--------------------------------------------------------------------------
    |
    | Configuration for chat message attachment uploads.
    | Sizes are in kilobytes (KB).
    |
    */

    'chat' => [
        'max_size' => env('CHAT_MAX_FILE_SIZE', 20480),
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'xls', 'xlsx', 'zip', 'rar'],
        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'application/pdf',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/x-rar-compressed',
            'application/vnd.rar',
        ],
        'path' => 'chat',
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Compression
    |--------------------------------------------------------------------------
    |
    | Default image compression settings applied to all uploaded images.
    | Non-image files are never compressed.
    |
    */

    'image' => [
        'max_width' => env('IMAGE_MAX_WIDTH', 2000),
        'max_height' => env('IMAGE_MAX_HEIGHT', 2000),
        'quality' => env('IMAGE_QUALITY', 85),
    ],

    /*
    |--------------------------------------------------------------------------
    | Orphan Cleanup
    |--------------------------------------------------------------------------
    |
    | Settings for the storage:cleanup artisan command.
    | Grace period is in hours — orphan files older than this are deleted.
    |
    */

    'orphan_cleanup' => [
        'grace_period_hours' => env('STORAGE_ORPHAN_GRACE_PERIOD', 24),
    ],

];
