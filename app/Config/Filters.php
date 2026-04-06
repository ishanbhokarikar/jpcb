<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes.
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
    ];

    /**
     * List of filter aliases that are always applied before and after every request.
     */
    public array $globals = [
        'before' => [
            'invalidchars',
        ],
        'after' => [
            'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a particular HTTP method.
     * CSRF protection is applied to all POST, PUT, PATCH, DELETE requests.
     */
    public array $methods = [
        'post'   => ['csrf'],
        'put'    => ['csrf'],
        'patch'  => ['csrf'],
        'delete' => ['csrf'],
    ];

    /**
     * List of filter aliases that should run on any before or after URI patterns.
     */
    public array $filters = [];
}
