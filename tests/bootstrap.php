<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

// PHPUnit applies its <php><server name="APP_ENV" .../></php> config AFTER this
// bootstrap file runs, so Dotenv would otherwise load the "dev" default from
// .env into $_ENV before PHPUnit's override reaches $_SERVER. Force it here
// since this bootstrap file only ever runs for the test suite.
$_SERVER['APP_ENV'] = $_ENV['APP_ENV'] = 'test';

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}
