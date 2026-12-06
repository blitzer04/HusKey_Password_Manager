<?php

require __DIR__ . '/../../vendor/autoload.php';

use Monolog\Logger;
use Monolog\Handler\LogglyHandler;
use Monolog\Handler\BufferHandler;
use Monolog\Handler\StreamHandler;

$logglyToken = getenv('LOGGLY_TOKEN');

$logger = new Logger('UW HusKey Manager');

if ($logglyToken) {
    $logglyHandler = new LogglyHandler($logglyToken.'/tag/monolog', Logger::INFO);
    $logger->pushHandler(new BufferHandler($logglyHandler));
} else {
    $logger->pushHandler(new StreamHandler('php://stderr', Logger::INFO));
}

$logger->info('Loggly Sending Informational Message');
?>