<?php

declare(strict_types=1);

namespace App;

use Psr\Log\LoggerInterface;

class Greeter
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function greet(string $name): string
    {
        $this->logger->info('Greeting requested', ['name' => $name]);

        return "Halo, {$name}!";
    }
}
//bimo
