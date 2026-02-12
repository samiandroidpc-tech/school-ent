<?php

use Laravel\Fortify\Actions\AttemptToAuthenticate;
use Laravel\Fortify\Actions\CanonicalizeUsername;
use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Features;

return [

    'guard' => 'web',

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],

    'features' => [
        // Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
        Features::updatePasswords(),
        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]),
    ],

    'username' => 'email',
    'email' => 'email',

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

    'home' => '/dashboard',

    'prefix' => '',

    'middleware' => ['web'],

    'limiters' => [
        'login' => null,
        'two-factor' => null,
    ],

    'paths' => [
        'login' => '/login',
        'logout' => '/logout',
        'register' => '/register',
        'password-reset' => '/forgot-password',
        'password-confirm' => '/user/confirm-password',
        'password-update' => '/user/password',
        'profile' => '/user/profile',
        'email-verification' => '/email/verify',
    ],

    'actions' => [
        'login' => [
            'driver' => AttemptToAuthenticate::class,
            'canonicalizer' => CanonicalizeUsername::class,
            'throttler' => EnsureLoginIsNotThrottled::class,
            'two_factor' => RedirectIfTwoFactorAuthenticatable::class,
        ],
        'prepare' => PrepareAuthenticatedSession::class,
    ],

];
