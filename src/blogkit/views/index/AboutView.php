<?php

namespace blogkit\views;

use blogkit\core\Content;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Content::$name ?> - About</title>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/aboutview.css">
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
</head>
<body>
    <div class="container">
        <div class="tabs">
            <a href="/" class="tab">[ Home ]</a>
            <a href="/about" class="tab active">[ About me ]</a>
            <a href="/projects" class="tab">[ Projects ]</a>
            <a href="/posts" class="tab">[ Posts ]</a>
        </div>    

        <div class="content">
            <h1>About me</h1>

            <div class="about-head">
                <img src="/assets/img/pfp.jpg">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda fuga consequatur nisi laborum itaque quia veniam dolorem provident necessitatibus porro voluptate, nostrum, vero consequuntur nemo ullam! Autem totam alias sunt.</p>
            </div>
        
            <h2>Contact me</h2>
            <p>Email: example@example.com</p>
        </div>

        <div class="footer">
            <p>Written by <a href="/"><?= Content::$name ?></a></p>
        </div>
    </div>
</body>
</html>