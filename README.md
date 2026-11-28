# NanoDeploi Shop

A small demo store (Laravel 13, SQLite, no build step) that went live at **https://shop.nanodeploi.com** from one chat message:

> Deploy thirdrowlabs/nanodeploi-shop to shop.nanodeploi.com

[NanoDeploi](https://nanodeploi.com) reviewed the repository, showed the plan, and after a "yes" created the site on its own server, built it in Docker, pointed the domain, turned on HTTPS and checked it was healthy.

How to do the same with your app: [nanodeploi.com/docs/ai-agents](https://nanodeploi.com/docs/ai-agents).

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Products are added by the migration. The database is a SQLite file in `storage/app`, so it survives deploys. Checkout is a demo: no payment, and only a first name is kept.

## Tests

```bash
php artisan test
```
