# Yiinventory

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Yii2](https://img.shields.io/badge/Yii2-2.0-0073BA?logo=yii&logoColor=white)](https://www.yiiframework.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-4-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Guzzle](https://img.shields.io/badge/HTTP-Guzzle-000000?logo=guzzle&logoColor=white)](https://docs.guzzlephp.org/)
[![License](https://img.shields.io/badge/License-BSD--3--Clause-blue.svg)](LICENSE.md)
[![Composer](https://img.shields.io/badge/Composer-ready-885630?logo=composer&logoColor=white)](https://getcomposer.org/)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%20configured-4B5563)](https://phpstan.org/)
[![Codeception](https://img.shields.io/badge/Tests-Codeception-B2181B)](https://codeception.com/)
[![Database](https://img.shields.io/badge/DB-SQLite%20%7C%20MySQL-4479A1?logo=mysql&logoColor=white)](config/db.php)
[![Deploy](https://img.shields.io/badge/Deploy-Railway-0B0D0E?logo=railway&logoColor=white)](docs/railway.md)

Yiinventory is a Yii 2 commerce catalog application that imports public product data by barcode or ISBN and turns it into local inventory listings ready for review and publication.

## Features

- Barcode and ISBN lookup with auto-detect or explicit source selection
- Pluggable catalog adapters for multiple public product APIs
- Normalized `catalog_product` records with confidence scoring
- Draft inventory listings with price, stock, pickup, delivery radius, and SEO fields
- Review workflow: draft, pending, published, rejected
- SEO-friendly public product pages for published listings
- Import audit trail via `catalog_import_event`
- Local SQLite for development; MySQL on Railway for production

## Catalog sources

| Source | Identifier type | Adapter |
|--------|-----------------|---------|
| Open Food Facts | Barcode (EAN/UPC) | `OpenFactsAdapter` |
| Open Products Facts | Barcode (EAN/UPC) | `OpenFactsAdapter` |
| Open Beauty Facts | Barcode (EAN/UPC) | `OpenFactsAdapter` |
| Open Pet Food Facts | Barcode (EAN/UPC) | `OpenFactsAdapter` |
| UPCitemdb | Barcode (EAN/UPC) | `UpcItemDbAdapter` |
| Open Library | ISBN | `OpenLibraryAdapter` |

## Architecture

```
modules/catalog/
  adapters/       HTTP clients for external product APIs
  contracts/      CatalogSourceAdapter interface
  controllers/    Import, inventory, and public product UI
  dto/            CatalogSourceResult value object
  models/         CatalogProduct, InventoryListing, forms, events
  services/       Lookup orchestration and persistence
  views/          Import, inventory, and product templates
```

Lookup flow:

1. User submits an identifier and optional source on the dashboard
2. `CatalogLookupService` selects adapters that support the identifier
3. Matching adapters return `CatalogSourceResult` DTOs ranked by confidence
4. `CatalogPersistenceService` saves a product and draft listing in a transaction
5. Operators enrich, submit, publish, or reject listings from Inventory

## Stack

| Layer | Technology |
|-------|------------|
| Language | PHP 8.2+ |
| Framework | Yii 2 Basic |
| UI | Bootstrap 4 |
| HTTP client | Guzzle 7 |
| Local database | SQLite (`runtime/yiinventory.sqlite`) |
| Production database | MySQL (Railway `MYSQL_URL`) |
| Static analysis | PHPStan |
| Code style | PHP_CodeSniffer (Yii2 standards) |
| Tests | Codeception (unit, functional, acceptance) |
| Deploy | Railway (Railpack) |

## Requirements

- PHP 8.2 or newer
- Composer
- PDO SQLite (local) and/or PDO MySQL (production)
- Network access for external catalog APIs

## Local setup

```sh
composer install
php yii migrate/up --interactive=0
php yii serve 127.0.0.1 --port=8081
```

Open:

```txt
http://127.0.0.1:8081
```

Optional seed data (when available):

```sh
php yii seed
```

## Workflow

1. Open the dashboard or Imports view
2. Enter a barcode or ISBN (example: `3017624010701`)
3. Choose a source or leave auto-detect enabled
4. Save a matched result as a draft inventory listing
5. Open Inventory and edit price, stock, logistics, and SEO fields
6. Submit for review, then publish or reject
7. View the public product page for published listings

## Quality checks

```sh
composer static
composer cs
composer tests
```

| Command | Purpose |
|---------|---------|
| `composer static` | PHPStan static analysis |
| `composer cs` | PHP_CodeSniffer style check |
| `composer cs-fix` | Auto-fix style issues |
| `composer tests` | Codeception suite |

## Environment

Copy `.env.example` as a reference for deployment variables.

| Variable | Required | Description |
|----------|----------|-------------|
| `YII_COOKIE_VALIDATION_KEY` | Production | Cookie validation secret |
| `MYSQL_URL` | Production | MySQL DSN from Railway MySQL service |
| `YII_ENV` | Optional | `prod` / `dev` (set by deploy command) |
| `YII_DEBUG` | Optional | `0` in production |

Local development uses SQLite by default via `config/db.php`.

## Railway deployment

Configuration lives in `railway.json`. The deploy pipeline:

1. Runs migrations: `php yii migrate/up --interactive=0`
2. Starts the app: `php yii serve 0.0.0.0 --port=${PORT:-8080} --docroot=@app/web`

Required service variable:

```sh
YII_COOKIE_VALIDATION_KEY=<long-random-string>
```

Attach a Railway MySQL service for persistent data. Full notes: [docs/railway.md](docs/railway.md).

## Project layout

```txt
commands/           Console commands (seed, hello)
config/             Web, console, DB, and params config
controllers/        Site controller
docs/               Deployment documentation
migrations/         Schema for catalog and inventory tables
modules/catalog/    Core catalog domain module
tests/              Codeception unit, functional, acceptance
views/              Site layouts and pages
web/                Public document root
```

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).
