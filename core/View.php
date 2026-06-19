<?php

declare(strict_types = 1);

namespace blogkit\core;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Psr7\Response;

class View
{
    public static function render(string $name, int $status = 200, array $data = []) : ResponseInterface
    {
        $path = str_replace(':', '/', $name) . '.php';
        $file = dirname(__DIR__) . '/src/views/' . $path;

        if (!file_exists($file)) 
            return new Response(500, [], "View not found: $name");

        extract($data, EXTR_SKIP);

        ob_start();
        include $file;
        $content = ob_get_clean();

        return new Response($status, ['Content-Type' => 'text/html'], $content);
    }
}