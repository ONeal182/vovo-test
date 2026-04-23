# Products API

Laravel API для поиска товаров с фильтрами, сортировкой и пагинацией.

## Запуск

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

API будет доступно на `http://localhost:8080/api/products`.

## Endpoint

`GET /api/products`

Параметры:

| Параметр | Описание |
| --- | --- |
| `q` | поиск по подстроке в `name` |
| `price_from` | минимальная цена |
| `price_to` | максимальная цена |
| `category_id` | id категории |
| `in_stock` | `true` или `false` |
| `rating_from` | минимальный рейтинг от 0 до 5 |
| `sort` | `price_asc`, `price_desc`, `rating_desc`, `newest` |
| `page` | номер страницы |
| `per_page` | размер страницы, максимум 100 |

Пример:

```bash
curl "http://localhost:8080/api/products?q=phone&price_from=100&price_to=1000&in_stock=true&sort=rating_desc&per_page=10"
```

## Проверка

```bash
docker compose exec app php artisan test
docker compose exec app ./vendor/bin/pint --test
```
