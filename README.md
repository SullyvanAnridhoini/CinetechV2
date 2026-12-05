# CinéTech

Catalogue de films (Symfony 8.1, PHP 8.4, SQLite) avec avis et watchlist.

## Prérequis
PHP 8.4+ (extensions pdo_sqlite, mbstring, xml) et Composer.

## Installation
```bash
composer install
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
php -S 127.0.0.1:8000 -t public
```

## Tests (base séparée var/data_test.db)
```bash
php bin/console --env=test doctrine:schema:drop --force
php bin/console --env=test doctrine:schema:create
php bin/console --env=test doctrine:fixtures:load -n
php bin/phpunit
```

## Comptes de test
| Email | Mot de passe | Rôle |
|---|---|---|
| admin@cinetech.fr | admin123 | ROLE_ADMIN |
| user@cinetech.fr | user1234 | ROLE_USER |
