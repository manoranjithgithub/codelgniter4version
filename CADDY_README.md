# Caddy configuration for this repository ✅

## Overview
This repo includes a `Caddyfile` that serves the CodeIgniter 4 app from the `public/` webroot and rewrites non-file requests to `index.php` (front controller).

## Files
- `Caddyfile` — ready-to-use configuration. Update `php_fastcgi` target to match your PHP/FrankenPHP listener.

## Quick steps to run & validate 🔧

1. (Optional) Fix Caddyfile formatting (recommended):

   ```bash
   caddy fmt --overwrite /path/to/Caddyfile
   ```

2. Reload Caddy with the new config:

   ```bash
   caddy reload --config /path/to/Caddyfile
   ```

   Or restart the container/service that runs Caddy/FrankenPHP.

3. Validate locally:

   ```bash
   # quick check that index is served
   curl -I http://localhost/

   # check that a static file is served
   curl -I http://localhost/robots.txt
   ```

   Expect `HTTP/1.1 200 OK` for successful responses.

4. If you used a unix socket for FrankenPHP, ensure Caddy can access that socket path (permissions).

## Notes
- If you want HTTP/2 or HTTP/3, enable TLS for the site (Caddy handles TLS automatically when a domain is used).
- The `root * /app/public` line is the important change — ensure your app files are actually at `/app` inside the container or adjust accordingly.

If you'd like, I can also: add a Docker-compose fragment that ties Caddy + FrankenPHP together, or open a PR with these files.