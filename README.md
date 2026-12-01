# Webshop 3D Print

Интернет-магазин 3D-печати на PHP + MySQL (XAMPP).

## Запуск

1. Скопируй `config/config.example.php` в `config/config.php` и впиши данные БД.
2. Импортируй `sql/schema.sql` через phpMyAdmin.
3. Открой http://localhost/web/webshop3Dprint/public/

## Структура

- `public/`: то, что открывается в браузере (index.php, assets)
- `src/includes/`: общие куски (шапка, подвал, подключение к БД)
- `config/`: настройки (`config.php` не попадает в git)
- `sql/`: схема базы данных
