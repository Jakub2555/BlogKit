# BlogKit

BlogKit is a lightweight blog and personal website template/framework built primarily with PHP. The only JavaScript dependency is used for syntax highlighting.

## Screenshots

<img src="images/3.png" width="700" alt="About me">
<img src="images/1.png" width="700" alt="Projects">
<img src="images/4.png" width="700" alt="Posts">
<img src="images/2.png" width="700" alt="Example post">

## Getting Started

### Creating Posts

- Blog posts are written in **Markdown**.
- Add new posts to the `posts_builder/posts/` directory.
- Every post must include a header with the following fields:
  - `?version:`
  - `?title:`
  - `?date:`
  - `?tags:`
- When updating an existing post, increment the `version` number. For example, `?version:1` becomes `?version:2`.
- After adding or updating posts, run `php BuildPosts.php`.

### Changing name

- You can change the username in `src/blogkit/Content.php`

## Dependencies

- [Highlight.js](https://highlightjs.org/) — Syntax highlighting for code blocks.
- [guzzlehttp/psr7](https://packagist.org/packages/guzzlehttp/psr7) — PSR-7 HTTP message implementation.
- [erusev/parsedown](https://github.com/erusev/parsedown) — Markdown parser