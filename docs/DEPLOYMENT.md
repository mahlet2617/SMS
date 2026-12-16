# Ubuntu deployment

1. Install PHP, MySQL, and required PHP extensions.
2. Clone the project and run `scripts/install.sh`.
3. Export database environment variables for the web server.
4. Configure Apache/Nginx to serve `public/` only.
5. Set session and PHP security options appropriate for the host.
6. Change the seed administrator password.
7. Run `php tests/run.php`.

For Apache, enable `mod_rewrite` and set the document root to `public/`. For PHP's development server, use `scripts/serve.sh`.

The application does not require a Node.js build step.
