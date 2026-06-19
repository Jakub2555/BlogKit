<?php

declare(strict_types = 1);

namespace blogkit\controllers;

use Psr\Http\Message\ResponseInterface;

use blogkit\controllers\BaseController;
use blogkit\core\View;
use blogkit\core\Content;

class PostController extends BaseController
{
    public function onGET(array $params, $request) : ResponseInterface
    {
        $postId = $params['id'];

        if ($postId >= count(Content::$posts))
            return View::render("errors:404", 404);

        $postData = Content::$posts[$postId];

        return View::render("index:PostView", 200, ['postData' => $postData]);
    }
}