<?php

class Controller
{
    public function run(string $action): string
    {
        if (!is_callable([$this, $action])) {
            throw new HttpNotFoundException();
        }

        return $this->$action();
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): string
    {
        extract($data, EXTR_SKIP);

        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';

        return (string) ob_get_clean();
    }
}