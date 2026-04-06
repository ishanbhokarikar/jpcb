<?php

namespace Config;

/**
 * Paths configuration.
 * NOTE: This class is required prior to Autoloader instantiation
 * and does not extend BaseConfig.
 */
class Paths
{
    /**
     * Path to the CodeIgniter system folder.
     * Using vendor path since we installed CI4 via Composer.
     */
    public string $systemDirectory = __DIR__ . '/../../vendor/codeigniter4/framework/system';

    /**
     * Path to the application folder.
     */
    public string $appDirectory = __DIR__ . '/..';

    /**
     * Path to the writable directory.
     */
    public string $writableDirectory = __DIR__ . '/../../writable';

    /**
     * Path to the tests directory.
     */
    public string $testsDirectory = __DIR__ . '/../../tests';

    /**
     * Path to the views directory.
     */
    public string $viewDirectory = __DIR__ . '/../Views';

    /**
     * Path to the directory containing the .env file.
     */
    public string $envDirectory = __DIR__ . '/../../';
}
