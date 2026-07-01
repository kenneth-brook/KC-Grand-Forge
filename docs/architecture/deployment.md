# Deployment Notes

## Shared hosting deployment

Preferred:

1. Upload repo files.
2. Point document root to `public/` if hosting allows.
3. Confirm `.htaccess` routing works.
4. Confirm PHP version 8.1+.
5. Confirm `/storage/logs` and `/storage/cache` are not publicly browseable.

Fallback:

If the host web root must be the repo root, use root `index.php` and root `.htaccess` to forward traffic into `public/index.php`.

## Local testing

```bash
php -S localhost:8080 -t public
```

## Syntax check

```bash
find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
```

## Future VPS checklist

- Nginx or Apache vhost points to `public/`.
- HTTPS enabled.
- Backups configured.
- Uptime monitoring enabled.
- Logs rotated.
- Deployment process documented.
