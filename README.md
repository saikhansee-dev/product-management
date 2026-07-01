# Product Management — Laravel Assessment

A Product CRUD admin dashboard and RESTful API built with Laravel 13, MySQL, and Docker (Laravel Sail).

---

## Tech Stack

- **Laravel 13** — PHP 8.5
- **MySQL 8.4**
- **Laravel Sail** — Docker development environment
- **Laravel Breeze** — Session-based admin authentication
- **Laravel Sanctum** — API token authentication
- **SpartnerNL/Laravel-Excel** — Excel export
- **l5-swagger** — Swagger UI API documentation
- **PHPUnit** — Feature tests

---

## Setup

### Prerequisites
- Docker Desktop with WSL2 integration enabled

### Installation

```bash
git clone <repo-url> product-management
cd product-management

cp .env.example .env

./vendor/bin/sail up -d

./vendor/bin/sail artisan migrate --seed

./vendor/bin/sail npm install && ./vendor/bin/sail npm run build
```

The application will be available at **http://localhost**.

### Default Admin Credentials

| Field    | Value               |
|----------|---------------------|
| Email    | admin@example.com   |
| Password | password            |

---

## Admin Dashboard

| URL                        | Description                         |
|----------------------------|-------------------------------------|
| `GET /admin/products`      | Product list (filter by status, paginated) |
| `GET /admin/products/create` | Create product form               |
| `POST /admin/products`     | Store new product                   |
| `GET /admin/products/{id}/edit` | Edit product form              |
| `PUT /admin/products/{id}` | Update product                      |
| `DELETE /admin/products/{id}` | Soft delete product              |
| `DELETE /admin/products/bulk-delete` | Bulk soft delete         |
| `GET /admin/products/export` | Download products as Excel        |

---

## REST API

Base URL: `http://localhost/api`

All endpoints require a Sanctum Bearer token in the `Authorization` header.

### Generate a token (via Tinker)

```bash
./vendor/bin/sail artisan tinker
$user = App\Models\User::first();
$user->createToken('api-token')->plainTextToken;
```

### Endpoints

| Method   | Endpoint                      | Description                  |
|----------|-------------------------------|------------------------------|
| GET      | `/api/products`               | List products (filter by `category_id`, paginated) |
| POST     | `/api/products`               | Create product               |
| GET      | `/api/products/{id}`          | Get product detail           |
| PUT      | `/api/products/{id}`          | Update product               |
| DELETE   | `/api/products/{id}`          | Soft delete product          |
| DELETE   | `/api/products/bulk-delete`   | Bulk soft delete             |

### Example Request

```bash
curl -X GET http://localhost/api/products \
  -H "Authorization: Bearer <your-token>" \
  -H "Accept: application/json"
```

### Example Response

```json
{
  "data": [
    {
      "id": 1,
      "name": "Laptop Pro 15",
      "description": "High performance laptop.",
      "price": "1299.99",
      "stock": 25,
      "enabled": true,
      "category_id": 1,
      "category_name": "Electronics",
      "created_at": "2026-07-01T00:00:00.000000Z",
      "updated_at": "2026-07-01T00:00:00.000000Z"
    }
  ],
  "meta": { "current_page": 1, "total": 5, ... }
}
```

---

## Swagger UI

After running `./vendor/bin/sail artisan l5-swagger:generate`, visit:

**http://localhost/api/documentation**

---

## Running Tests

```bash
./vendor/bin/sail artisan test
```

Tests cover:
- Unauthenticated request rejection
- List products
- Filter products by category
- Create product (success + validation failure)
- Show product (includes `category_name` in response)
- Update product
- Delete product (soft delete)
- Bulk delete products

---

## Assumptions & Design Choices

- **Single seeded admin, no registration route** — Breeze scaffolds registration out of the box, but keeping it would mean anyone could register and immediately access the admin dashboard — Breeze has no concept of roles. Solving that properly (role checks, invite-only flow, or a superadmin-creates-accounts system) is outside the scope of this assessment. A single admin user is seeded instead, and the register route was removed.

- **Dual authentication: Breeze for dashboard, Sanctum for API** — The dashboard uses session-based auth (Breeze) because it is server-rendered; sessions and CSRF protection are the correct fit for HTML forms. The API uses Sanctum Bearer tokens because API clients (Postman, mobile apps, third-party integrations) are stateless and cannot maintain a session. No dedicated `/api/login` endpoint was built because the assessment only required authenticated product operations, not an auth flow.

- **Soft deletes only** — Products may be referenced by future features such as orders or analytics. Permanently deleting a product could break historical records. Soft delete keeps the row in the database with a `deleted_at` timestamp so it can be recovered, while remaining invisible to normal queries.

- **Flat MVC, no service or repository layer** — The operations here are straightforward CRUD: validate input, save to database, return a response. Introducing a service or repository layer would add indirection without solving any real problem at this scale. These patterns are noted in Future Improvements for when the business logic grows complex enough to justify them.

- **API filters by `category_id`, dashboard filters by `status`** — The assessment specifies these separately: "Filter products based on the Category" for the API list endpoint, and "filtering by status" for the dashboard. Each surface has a different primary use case so each exposes a different filter.

- **Pagination at 10 per page** — 10 is a standard default for admin tables, balancing readability against the number of database rows fetched per request. Both the dashboard and API use the same page size for consistency.

- **API Resources** (`ProductResource`) — The raw Eloquent model would expose `deleted_at` and cast `enabled` as an integer. The Resource class controls the exact JSON shape returned, casts types correctly, and resolves `category_name` from the eager-loaded relationship — which the assessment explicitly required alongside `category_id`.

- **Form Requests** (`StoreProductRequest`, `UpdateProductRequest`) — The assessment explicitly requires Form Requests for validation. They also keep the controller methods clean by moving validation rules out of the controller body entirely.

- **Excel export uses `FromQuery` + `WithHeadings` + `WithMapping`** — `FromQuery` streams results directly from the database rather than loading all rows into memory at once, which is more efficient for large datasets. `WithHeadings` adds a labelled header row. `WithMapping` resolves each product's category name so the spreadsheet is human-readable without requiring a join in a separate tool.

- **PHP 8.5 with `--ignore-platform-reqs`** — `SpartnerNL/Laravel-Excel` has not yet updated its `phpoffice/phpspreadsheet` dependency constraint to allow PHP 8.5. The package functions correctly at runtime on PHP 8.5; the flag bypasses only the version declaration, not any actual compatibility issue.

---

## Future Improvements

- Repository pattern for better testability and separation of concerns
- Service layer for complex business logic
- Role-based access control via Spatie Permissions (multi-role admin support)
- Queue-based Excel export for large datasets
- API versioning (`/api/v1/`) when breaking changes are introduced
- Redis caching for product listings
