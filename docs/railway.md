# Railway Deployment

Yiinventory is configured for Railway through `railway.json`.

## Service

Deploy the repository as a Railway service. Railway's Railpack builder detects PHP from `composer.json`, installs Composer dependencies, and runs the configured start command.

The app starts with:

```sh
YII_ENV=prod YII_DEBUG=0 php yii serve 0.0.0.0 --port=${PORT:-8080} --docroot=@app/web
```

Migrations run before each deploy:

```sh
YII_ENV=prod YII_DEBUG=0 php yii migrate/up --interactive=0
```

## Database

For local development, Yii uses SQLite at `runtime/yiinventory.sqlite`.

On Railway, add a MySQL service to the project. Railway exposes `MYSQL_URL`, `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, and `MYSQLDATABASE`; `config/db.php` reads `MYSQL_URL` automatically.

## Variables

Set this variable on the app service:

```sh
YII_COOKIE_VALIDATION_KEY=<long-random-string>
```

`YII_ENV` and `YII_DEBUG` are set by the Railway start command.
