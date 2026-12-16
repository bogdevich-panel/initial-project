<?php

/**
 * Common bootstrap for every entry point (web, console, tests):
 * autoloader, env() helper and loading of the .env file.
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable(dirname(__DIR__))->safeLoad();
