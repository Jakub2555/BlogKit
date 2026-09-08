<?php

namespace blogkit\views;

use blogkit\core\Content;

?>

<!DOCTYPE html>
<html lang="en">\
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Content::$name . " - " . $postData['title'] ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/styles/github-dark.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/postview.css">
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
</head>
<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/highlight.min.js"></script>
    <script>hljs.highlightAll();</script>

    <div class="container">
        <div class="tabs">
            <a href="/" class="tab">[ Home ]</a>
            <a href="/about" class="tab">[ About me ]</a>
            <a href="/projects" class="tab">[ Projects ]</a>
            <a href="/posts" class="tab">[ Posts ]</a>
        </div>    

        <div class="post-content">
            <div class="post-header">
                <h1> <?= $postData['title'] ?> </h1>
                <p>Date: <?= $postData['date'] ?> </p>
                <p>Tags: #<?= implode(' #', $postData['tags']) ?></p>
            </div>
            
            <?= file_get_contents(dirname(__DIR__, 2) .  '/posts/' . $postData['slug'] . '.html') ?>
        </div>

        <div class="footer">
            <p>Written by <a href="/"><?= Content::$name ?></a></p>
        </div>
    </div>
</body>
</html>