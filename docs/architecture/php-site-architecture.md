# PHP Site Architecture

## Purpose

This site intentionally uses PHP and vanilla JavaScript so it can run on shared hosting now and move to VPS later without a framework migration circus.

## Web root

Preferred production setup points the domain web root to `public/`.

If the host cannot do that, root `index.php` and root `.htaccess` forward requests into `public/index.php`.

## Request flow

```text
Browser request
→ public/.htaccess
→ public/index.php
→ route lookup
→ app/partials/head.php
→ app/partials/header.php
→ app/pages/{page}.php
→ app/partials/footer.php
```

## Data files

Structured content lives in `app/data/`.

This keeps V1 simple and gives a future upgrade path to Story Forge, flat-file content, SQLite, MySQL, or API-backed content.

## Future content engine

Field Notes may later be powered by Story Forge style content. Until then, static page templates and data files are acceptable.

## Security basics

- Escape output with `e()`.
- Keep app files outside public web root where possible.
- Do not commit secrets.
- Do not expose storage logs/cache.
- Use `.htaccess` to prevent directory indexing.
