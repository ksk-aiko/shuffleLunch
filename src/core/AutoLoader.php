<?php

class AutoLoader
{
    private array $directories = [];

    public function register(): void
    {
        spl_autoload_register([$this, 'loadClass']);
    }

    public function registerDir(string $directory): void
    {
        $this->directories[] = $directory;
    }

    private function loadClass(string $className): void
    {
        foreach ($this->directories as $directory) {
            $file = $directory . '/' . $className . '.php';
            if (is_readable($file)) {
                require_once $file;

                return;
            }
        }
    }
}