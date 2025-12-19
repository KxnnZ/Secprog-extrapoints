# Secure Login/Register Demo (SecProg)
This project is a simple, secure login/register page built with PHP, MySQL, Redis, and Nginx, all orchestrated by Docker Compose.

Stack
- Nginx (reverse proxy, static files, basic rate limiting)
- PHP-FPM 8.2 (auth logic)
- MySQL 8 (user storage)
- Redis (application rate limiting)

Architecture
- `nginx` serves `/public` and forwards PHP requests to `php`.
- `php` connects to `db` for user data and `redis` for rate limiting.
- `db` initializes schema from `db/init.sql`.

Security features
- Password hashing with `password_hash`.
- Prepared statements to avoid SQL injection.
- CSRF token per session for form submissions.
- Session hardening (httponly, strict mode, same-site cookies).
- Rate limiting with Redis (login/register) and Nginx (`limit_req_zone`).
- Security headers set in Nginx.

Run locally
docker compose up --build

Open `http://localhost:8080`.

Files

- `docker-compose.yml` - service orchestration
- `Dockerfile` - PHP build with extensions
- `nginx/nginx.conf` and `nginx/default.conf` - server configuration
- `db/init.sql` - schema initialization
- `app/public/index.php` - main router
- `app/src/bootstrap.php` - DB, Redis, session, CSRF helpers
