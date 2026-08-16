# Octomake landing

Laravel + SQLite. Quote form saves into `database/database.sqlite`.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

- Site: http://127.0.0.1:8000
- Inbox: http://127.0.0.1:8000/inbox

Set `INBOX_PASSWORD` in `.env`. Logs: `storage/logs/laravel.log`.
