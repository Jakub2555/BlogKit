<?php

declare(strict_types = 1);

namespace blogkit\core;

class Content
{
    static string $name = 'ExampleUser';

    static array $posts = [
        [
            'file' => 'example_post.html',
            'name' => 'Example Post!',
            'date' => '2025-09-10',
            'tags' => ['RE', 'Cooking', 'Coding']
        ]
    ];
}