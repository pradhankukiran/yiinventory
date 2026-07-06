# Yiinventory

Yiinventory is a Yii 2 commerce catalog app for importing public product data and turning it into local inventory listings.

It supports lookup from:

- Open Food Facts
- Open Products Facts
- Open Beauty Facts
- Open Pet Food Facts
- UPCitemdb
- Open Library

Imported products are normalized into catalog records, saved as draft inventory listings, enriched with seller fields, reviewed, published, and exposed through SEO-friendly public product pages.

## Stack

- PHP 8.2+
- Yii 2
- Bootstrap 4
- Guzzle HTTP client
- SQLite locally
- Railway MySQL in production

## Local Setup

```sh
composer install
php yii migrate/up --interactive=0
php yii serve 127.0.0.1 --port=8081
```

Open:

```txt
http://127.0.0.1:8081
```

## Workflow

1. Go to `Imports`.
2. Enter a barcode or ISBN.
3. Pick a source or use auto-detect.
4. Save a matched result as a draft listing.
5. Open `Inventory`.
6. Edit local price, stock, pickup, delivery radius, and SEO fields.
7. Submit, publish, or reject the listing.
8. Open the public page for published products.

Known test identifier:

```txt
3017624010701
```

## Checks

```sh
composer static
composer cs
composer tests
```

## Railway

Railway deployment is configured in `railway.json`.

Required variable:

```sh
YII_COOKIE_VALIDATION_KEY=<long-random-string>
```

Add a Railway MySQL service for persistent production data. Railway exposes `MYSQL_URL`; `config/db.php` reads it automatically.

Deployment runs migrations before starting:

```sh
YII_ENV=prod YII_DEBUG=0 php yii migrate/up --interactive=0
```

More detail: `docs/railway.md`.
