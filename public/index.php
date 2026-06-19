<?php

declare(strict_types = 1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

require dirname(__DIR__) . "/vendor/autoload.php";

use GuzzleHttp\Psr7\ServerRequest;

use blogkit\core\Router;

$request = ServerRequest::fromGlobals();

$router = new Router();

$router->add_route("/", "IndexController");
$router->add_route("/about", "AboutController");
$router->add_route("/projects", "ProjectsController");
$router->add_route("/posts", "PostsController");
$router->add_route("/post/{id}", "PostController");

$response = $router->dispatch($request);

http_response_code($response->getStatusCode());

foreach ($response->getHeaders() as $name => $values) 
{
    foreach ($values as $value) 
    {
        header("$name: $value", false);
    }
}

echo $response->getBody();