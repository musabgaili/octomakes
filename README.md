# Octomake landing

Laravel + SQLite. Arabic/English landing, quote form saved locally.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

- Site: http://127.0.0.1:8000
- Leads inbox: http://127.0.0.1:8000/inbox?k=YOUR_INBOX_KEY

Set `INBOX_KEY` in `.env`. Do not commit `.env` or `env`.
