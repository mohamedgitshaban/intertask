# Performance Test API (PHP Core)

## Setup
- Requirements: PHP 8.1+, Composer (optional), MySQL 8+ (or PostgreSQL with minor SQL tweaks).
- Create database `perf_test` and run:
  - `mysql -u root -p perf_test < schema.sql`
  - `mysql -u root -p perf_test < seed.sql`

## Run
- Built-in server: `php -S 127.0.0.1:8080 -t public`
- Now test:
  - `GET http://127.0.0.1:8080/products`
  - `POST http://127.0.0.1:8080/products`
  - `GET http://127.0.0.1:8080/reports/top-selling`
  - `POST http://127.0.0.1:8080/sales`

## Endpoints

### GET /products
- Filters: `name`, `min_price`, `max_price`, `category`
- Pagination: `limit` (1–100, default 20), `offset` (>=0, default 0)
- Response:
```json
{ "data": [ ... ], "meta": { "total": 123, "limit": 20, "offset": 0 } }
