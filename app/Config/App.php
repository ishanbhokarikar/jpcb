<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /*
    |--------------------------------------------------------------------------
    | Base Site URL
    |--------------------------------------------------------------------------
    */
    public string $baseURL = 'http://localhost/JPCB-CI4/public/';

    /**
     * Allowed Hostnames in the URL.
     */
    public array $allowedHostnames = [];

    /**
     * Index File
     */
    public string $indexPage = '';

    /**
     * URI PROTOCOL
     */
    public string $uriProtocol = 'REQUEST_URI';

    /*
    |--------------------------------------------------------------------------
    | Default Locale
    |--------------------------------------------------------------------------
    */
    public string $defaultLocale = 'en';
    public bool   $negotiateLocale = false;
    public array  $supportedLocales = ['en'];

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    */
    public string $appTimezone = 'Asia/Kolkata';

    /*
    |--------------------------------------------------------------------------
    | Default Character Set
    |--------------------------------------------------------------------------
    */
    public string $charset = 'UTF-8';

    /*
    |--------------------------------------------------------------------------
    | Force HTTPS
    |--------------------------------------------------------------------------
    */
    public bool $forceGlobalSecureRequests = false;

    /*
    |--------------------------------------------------------------------------
    | Reverse Proxy IPs
    |--------------------------------------------------------------------------
    */
    public string|array $proxyIPs = '';

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    */
    public bool $CSPEnabled = false;

    public function __construct()
    {
        parent::__construct();

        if (! isset($_SERVER['HTTP_HOST'], $_SERVER['SCRIPT_NAME'])) {
            return;
        }

        $scheme = 'http';

        if (
            (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443')
        ) {
            $scheme = 'https';
        }

        $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $basePath = $basePath === '/' || $basePath === '.' ? '' : trim($basePath, '/');

        $this->baseURL = $scheme . '://' . $_SERVER['HTTP_HOST'] . '/';

        if ($basePath !== '') {
            $this->baseURL .= $basePath . '/';
        }
    }
}
