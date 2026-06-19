<?php

declare(strict_types = 1);

namespace blogkit\controllers;

use Psr\Http\Message\ResponseInterface;

use blogkit\controllers\BaseController;
use blogkit\core\View;

class ProjectsController extends BaseController
{
    public function onGET(array $params, $request) : ResponseInterface
    {
        return View::render("index:ProjectsView");
    }
}