<?php

namespace blogkit\views;

use blogkit\core\Content;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Content::$name ?></title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
</head>
<body>
    <div class="container">
        <div class="tabs">
            <a href="/" class="tab active">[ Home ]</a>
            <a href="/about" class="tab">[ About me ]</a>
            <a href="/projects" class="tab">[ Projects ]</a>
            <a href="/posts" class="tab">[ Posts ]</a>
        </div>

        <div class="content">
            <h1>Welcome to this blog!</h1>
            <p>Yay</p>
        </div>

        <div class="footer">
            <p>Written by <a href="/"><?= Content::$name ?></a></p>
        </div>
    </div>
</body>
</html>