<?php

use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    public function testItResolvesARegisteredRoute(): void
    {
        $router = new Router([
            '/employee' => ['controller' => 'employee', 'action' => 'index'],
        ]);

        self::assertSame(
            ['controller' => 'employee', 'action' => 'index'],
            $router->resolve('/employee')
        );
    }

    public function testItReturnsNullForAnUnknownRoute(): void
    {
        $router = new Router([]);

        self::assertNull($router->resolve('/missing'));
    }
}
