<?php
namespace Core;

use Core\Http\Request;
use Core\Http\Router;
use Core\Container\Container;

class Application
{
    public function __construct(
        private readonly Container $container,
        private readonly Router $router
    ) {}

    public function run(): void
    {
        $request  = $this->container->make(Request::class);
        $response = $this->router->dispatch($request, $this->container);
        $response->send();
    }
}
