
<?php

use App\Models\ModelUser;
use App\Models\Masyarakat;

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],


    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [

        // Login Admin dan Petugas
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // Login khusus Masyarakat
        'masyarakat' => [
            'driver' => 'session',
            'provider' => 'masyarakat',
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */

    'providers' => [

        // Model untuk Admin dan Petugas
        'users' => [
            'driver' => 'eloquent',
            'model' => ModelUser::class,
        ],

        // Model untuk Masyarakat
        'masyarakat' => [
            'driver' => 'eloquent',
            'model' => Masyarakat::class,
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */

    'passwords' => [

        'users' => [
            'provider' => 'users',
            'table' => env(
                'AUTH_PASSWORD_RESET_TOKEN_TABLE',
                'password_reset_tokens'
            ),
            'expire' => 60,
            'throttle' => 60,
        ],

        'masyarakat' => [
            'provider' => 'masyarakat',
            'table' => env(
                'AUTH_PASSWORD_RESET_TOKEN_TABLE',
                'password_reset_tokens'
            ),
            'expire' => 60,
            'throttle' => 60,
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */

    'password_timeout' => env(
        'AUTH_PASSWORD_TIMEOUT',
        10800
    ),

];
