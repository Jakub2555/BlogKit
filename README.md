# BlogKit

BlogKit is a lightweight blog and personal website template/framework built primarily with PHP. The only JavaScript dependency is used for syntax highlighting.

## Screenshots

<img src="images/3.png" width="700" alt="About me">
<img src="images/1.png" width="700" alt="Projects">
<img src="images/4.png" width="700" alt="Posts">
<img src="images/2.png" width="700" alt="Example post">

## Getting Started

### Creating Posts

- Blog posts are written in HTML.
- Add new posts to the `src/posts/` directory.

### Adding Content

- To register a new post, extend the posts array in `Content.php`.
- You can also update the site author information in the same file.
- `Content.php` is located in the `core/` directory.

## Dependencies

- [Highlight.js](https://highlightjs.org/) — Syntax highlighting for code blocks.
- [guzzlehttp/psr7](https://packagist.org/packages/guzzlehttp/psr7) — PSR-7 HTTP message implementation.