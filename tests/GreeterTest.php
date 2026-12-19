<?php

declare(strict_types=1);

namespace Tests;

use App\Greeter;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class GreeterTest extends TestCase
{
    #[Test]
    public function shouldReturnGreetingWhenNameGiven(): void
    {
        // Arrange
        $greeter = new Greeter(new NullLogger());

        // Act & Assert
        $this->assertSame('Halo, Budi!', $greeter->greet('Budi'));
    }
}
