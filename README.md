# Projet Livraison

Application minimale basée sur FlightPHP et SQLite.

## Installation

```bash
composer install
php database/init.php
composer start
```

L'application est ensuite disponible sur `http://localhost:8000`.

## Structure

```text
app/
├── config/services.php
├── controllers/
├── models/
└── views/
database/
├── init.php
└── livraison.sqlite
public/
└── index.php
vendor/
composer.json
```
