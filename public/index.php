<?php

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
$basePath = dirname(__DIR__);

// Include the autoloader
require_once $basePath . '/autoload.php';

// Include the routes file
require_once $basePath . '/routes/routes.php';
