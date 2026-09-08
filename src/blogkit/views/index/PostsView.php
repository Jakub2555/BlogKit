<?php

namespace blogkit\views;

use blogkit\core\Content;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Content::$name ?> - Posts</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
</head>
<body>
    <div class="container">
        <div class="tabs">
            <a href="/" class="tab">[ Home ]</a>
            <a href="/about" class="tab">[ About me ]</a>
            <a href="/projects" class="tab">[ Projects ]</a>
            <a href="/posts" class="tab active">[ Posts ]</a>
        </div>    

        <div class="content">
            <h1>Posts</h1>

            <?php foreach (array_reverse(Content::$posts, true) as $id => $post): ?>
                <a href="/post/<?= $id ?>">
                    <?= htmlspecialchars($post['date']) ?>
                    / 
                    <?= htmlspecialchars($post['title']) ?>
                </a><br>
            <?php endforeach; ?>
        </div>

        <div class="footer">
            <p>Written by <a href="/"><?= Content::$name ?></a></p>
        </div>
    </div>
</body>
</html>