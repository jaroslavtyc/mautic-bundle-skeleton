<?php
define('FOM_TESTS_VENDOR_DIR', getenv('COMPOSER_VENDOR_DIR') ?: __DIR__ . '/../../vendor');

require_once FOM_TESTS_VENDOR_DIR . '/autoload.php';

error_reporting(-1);
ini_set('display_errors', '1');

ini_set('xdebug.max_nesting_level', '200');
