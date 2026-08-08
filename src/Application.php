<?php

class Application
{
    private Router $router;
    private Response $response;

    public function __construct()
    {
        $this->router = new Router($this->registerRoutes());
        $this->response = new Response();
    }

    public function run(): void
    {
        try {
            $params = $this->router->resolve($this->getPathInfo());
            if ($params === null) {
                throw new HttpNotFoundException();
            }

            $this->runAction($params['controller'], $params['action']);
        } catch (HttpNotFoundException) {
            $this->render404Page();
        }

        $this->response->send();
    }

    private function runAction(string $controllerName, string $action): void
    {
        $controllerClass = ucfirst($controllerName) . 'Controller';
        if (!class_exists($controllerClass) || !is_subclass_of($controllerClass, Controller::class)) {
            throw new HttpNotFoundException();
        }

        $controller = new $controllerClass();
        $content = $controller->run($action);
        $this->response->setContent($content);
    }

    /**
     * @return array<string, array{controller: string, action: string}>
     */
    private function registerRoutes(): array
    {
        return [
            '/' => ['controller' => 'shuffle', 'action' => 'index'],
            '/shuffle' => ['controller' => 'shuffle', 'action' => 'create'],
            '/employee' => ['controller' => 'employee', 'action' => 'index'],
            '/employee/create' => ['controller' => 'employee', 'action' => 'create'],
        ];
    }

    private function getPathInfo(): string
    {
        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    }

    private function render404Page(): void
    {
        $this->response->setStatusCode(404);
        $this->response->setStatusText('Not Found');
        $path = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES, 'UTF-8');

        $content = <<<EOT
            <!DOCTYPE html>
            <html>
            <head>
                <title>404 Not Found</title>
            </head>
            <body>
                <h1>404 Not Found</h1>
                <p>The requested URL {$path} was not found on this server.</p>
            </body>
            </html>
        EOT;
        
        $this->response->setContent($content);
    }
}
