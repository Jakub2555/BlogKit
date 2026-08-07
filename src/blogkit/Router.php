<?php

declare(strict_types = 1);

namespace blogkit\core;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

use blogkit\core\View;

class Router
{
    protected array $routes = [];

    public function add_route(string $path, string $controller) : void
    {
        $this->routes[] = [
            'path' => $this->path_to_regex($path),
            'controller' => $controller
        ];
    }

    protected function path_to_regex(string $path) : string
    {
        return '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path) . '$#';
    }

    public function dispatch(RequestInterface $request) : ResponseInterface
    {
        $uri = $request->getUri()->getPath();
        $method = strtoupper($request->getMethod());

        foreach ($this->routes as $route)
        {
            if (preg_match($route['path'], $uri, $matches)) 
            {
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);

                $controllerClass = 'blogkit\\controllers\\' . $route['controller'];

                if (!class_exists($controllerClass)) 
                    return View::render("errors:500", 500, ['msg' => "Controller $controllerClass not found"]);

                $controller = new $controllerClass();
                $handler = 'on' . $method;

                if (!method_exists($controller, $handler))
                    return View::render("errors:405", 405, ['msg' => 'Method']);

                return $controller->$handler($params, $request);
            }
        }

        return View::render("errors:404", 404);
    }
}