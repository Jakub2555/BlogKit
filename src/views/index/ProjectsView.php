<?php

namespace blogkit\views;

use blogkit\core\Content;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Content::$name ?> - Projects</title>
    
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/projectsview.css">
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
</head>
<body>
    <div class="container">
        <div class="tabs">
            <a href="/" class="tab">[ Home ]</a>
            <a href="/about" class="tab">[ About me ]</a>
            <a href="/projects" class="tab active">[ Projects ]</a>
            <a href="/posts" class="tab">[ Posts ]</a>
        </div>    

        <div class="content">
            <h1>Projects</h1>

            <a href="https://example.com/" class="project">
                <h3>Example 1</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsa sit esse eius at repellendus ipsum explicabo maxime? Est eligendi sint quam atque voluptatem dolore velit amet asperiores. Iure, voluptas. Ut?</p>
            </a>

            <a href="/about" class="project">
                <h3>Example 2</h3>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Excepturi, sapiente debitis similique aspernatur magni velit. Id soluta modi expedita, fugit quos aspernatur officiis culpa ad suscipit pariatur aliquam. Officia, ullam.</p>
            </a>
        </div>

        <div class="footer">
            <p>Written by <a href="/"><?= Content::$name ?></a></p>
        </div>
    </div>
</body>
</html>