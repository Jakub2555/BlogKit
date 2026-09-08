<?php

declare(strict_types = 1);

namespace blogkit\controllers;

use Psr\Http\Message\ResponseInterface;

use blogkit\core\View;

class BaseController
{
    public function onGET(array $params, $request) : ResponseInterface
    {
        return View::render("errors:405", 405, ['msg' => 'GET']);
    }
}