<?php

declare(strict_types=1);

require_once(__DIR__ . "/Parsedown.php");
require_once(dirname(__DIR__) . "/src/blogkit/Content.php");

use blogkit\core\Content;

$posts = glob(__DIR__ . "/posts/*.md");

function parse_md_header($content): array
{
    $data = [];
    $line_idx = 0;

    foreach (preg_split('/\R/', $content, -1, PREG_SPLIT_NO_EMPTY) as $line)
    {
        if ($line_idx >= 4)
            break;

        if (!str_starts_with($line, '?'))
            continue;

        $pair = explode(':', substr($line, 1), 2);

        $data[trim($pair[0])] = trim($pair[1]);

        $line_idx += 1;
    }

    if (isset($data['tags']))
        $data['tags'] = array_map('trim', explode(',', $data['tags']));

    return $data;
}

function build_html(string $content, string $file_name): void
{
    $parsed_html = Parsedown::instance()->setBreaksEnabled(true)->text($content);
    file_put_contents(dirname(__DIR__) . "/src/blogkit/posts/" . $file_name, $parsed_html);
}

$new_content = Content::$posts;

foreach ($posts as $file)
{
    $content = file_get_contents($file);

    $header = parse_md_header($content);
    $slug = pathinfo($file, PATHINFO_FILENAME);
    $html_file = $slug . '.html';
    $markdown_content = implode("\n", array_slice(preg_split('/\R/', $content), 4));
    
    $index = array_search($slug, array_column($new_content, 'slug'), true);
    if ($index !== false) 
    {
        if ($new_content[$index]['version'] !== $header['version'])
        {
            $new_content[$index]['version'] = $header['version'];
            $new_content[$index]['title'] = $header['title'];
            $new_content[$index]['date'] = $header['date'];
            $new_content[$index]['tags'] = $header['tags'];

            build_html($markdown_content, $html_file);
        }
    } else
    {
        $new_content[] = [
            'version' => $header['version'],
            'slug' => $slug,
            'title' => $header['title'],
            'date' => $header['date'],
            'tags' => $header['tags']
        ];

        build_html($markdown_content, $html_file);
    }
}

$content = "<?php\n\n";
$content .= "declare(strict_types=1);\n\n";
$content .= "namespace blogkit\\core;\n\n";
$content .= "class Content\n{\n";
$content .= "    static string \$name = " . var_export(Content::$name, true) . ";\n\n";
$content .= "    static array \$posts = " . var_export($new_content, true) . ";\n";
$content .= "}\n";

file_put_contents(dirname(__DIR__) . "/src/blogkit/Content.php", $content);