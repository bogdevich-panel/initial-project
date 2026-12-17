<?php
declare(strict_types=1);

/**
 * Common bootstrap for every entry point (web, console, tests):
 * autoloader, env() helper and loading of the .env file.
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

if (!function_exists('env')) {
    /**
     * Returns a value from the environment (.env or real environment variables).
     * Values "true"/"false"/"null"/"empty" (and parenthesised forms) are cast to native types.
     *
     * @param string $key
     * @param mixed $default value returned when the variable is not set
     * @return mixed
     */
    function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        if ($value === false || $value === null || $value === '') {
            return $default;
        }

        switch (strtolower((string) $value)) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'null':
            case '(null)':
                return null;
            case 'empty':
            case '(empty)':
                return '';
        }

        return $value;
    }
}

// Immutable: real environment variables take precedence over the .env file.
Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2))->safeLoad();
