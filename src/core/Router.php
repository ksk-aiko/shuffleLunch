<?php

class Router
{
    /** @var array<string, array{controller: string, action: string}> */
    private array $routes;

    /**
     * @param array<string, array{controller: string, action: string}> $routes
     */
    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    /**
     * @return array{controller: string, action: string}|null
     */
    public function resolve(string $path): ?array
    {
        return $this->routes[$path] ?? null;
    }
}