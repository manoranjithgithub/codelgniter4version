Deployment notes for Nimbuz

If you're deploying this CodeIgniter 4 app to Nimbuz, ensure the following:

1) Document root
- Point your web server's document root to the `public/` folder of this project. This is required for CodeIgniter to work correctly.

2) Procfile (Heroku-style)
- A `Procfile` is included to run Apache with the correct document root. Nimbuz recognizes a Procfile for PHP apps:

  web: sh bin/start  # falls back to php -S locally if vendor script is missing

3) Rewrite / mod_rewrite
- If using Apache, ensure `mod_rewrite` is enabled so `public/.htaccess` can route requests to `index.php`.

4) Health check
- A simple health route is available at `/health` and a static `public/status.html` page. Use these to verify the app is serving static and dynamic content.

5) Environment variables
- Use the platform env settings to set `HOST`, `DATABASE`, `DB_USER`, `PASSWORD`, and `DB_PORT` or add them to `.env` (avoid committing secrets).

6) Logs
- If the site returns 404 on the platform, check platform logs for build/runtime errors and verify the Procfile is used and the service started. Also check that the document root points to `public/`.

Local development / troubleshooting
- The supplied `Procfile` now points to `sh bin/start` which will attempt to run `vendor/bin/heroku-php-apache2 public/` if present (as on Heroku), and otherwise will fall back to `php -S` for simple local testing.
- To run locally: `sh bin/start` or run `php -S localhost:8080 -t public/` directly.
- If you need `bin/start` to be executable in your repo, run (on POSIX/git Bash):
  `git update-index --add --chmod=+x bin/start` or `chmod +x bin/start`.

If you want, I can add an automated deployment script or check the current Nimbuz app logs for you if you provide access or the logs here.