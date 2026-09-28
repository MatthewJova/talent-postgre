<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supabase URL
    |--------------------------------------------------------------------------
    |
    | The base URL of your Supabase project (without trailing slash).
    |
    */

    'url' => env('SUPABASE_URL'),

    /*
    |--------------------------------------------------------------------------
    | Supabase Storage Bucket
    |--------------------------------------------------------------------------
    |
    | The default bucket name used for file storage.
    |
    */

    'bucket' => env('SUPABASE_BUCKET', 'uploads'),

];
