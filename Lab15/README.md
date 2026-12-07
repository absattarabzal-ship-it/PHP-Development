# Lab 15 — Products CRUD & JSON API (Variant 8)

Предметная область: **Товары** (`products`), числовое поле `stock` в диапазоне **1–1000**[cite: 8].

## Окружение и зависимости
- **PHP**: `^8.2`
- **Composer**: `2.x`
- **БД**: MySQL (`InnoDB`, `utf8mb4`)
- **Расширения PHP**: `pdo`, `pdo_mysql`, `mbstring`, `json`, `curl` (для HTTP-клиента/тестов)[cite: 2]

## Подготовка тестовой БД
```sql
CREATE DATABASE IF NOT EXISTS php_lab15_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;