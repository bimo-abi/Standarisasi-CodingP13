<?php

declare(strict_types=1);

use App\Greeter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

require __DIR__ . '/vendor/autoload.php';

$logger = new Logger('app');
$logger->pushHandler(new StreamHandler('php://stderr'));

header('Content-Type: text/plain; charset=utf-8');
echo (new Greeter($logger))->greet('Dunia');
