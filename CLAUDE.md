# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Environment

- **Stack:** Procedural PHP + MySQL/PDO, Bootstrap 5.3.2 frontend — no frameworks, no Composer, no npm
- **Web server:** Apache via XAMPP (local XAMPP htdocs directory)
- **Access:** `http://localhost/<repo-folder>/login.php`

## Setup

1. Create a MySQL database and import the schema:
   ```sql
   source sql/init.sql
   ```
2. Configure credentials in `includes/db.php` or via environment variables:
   - `DB_HOST` (default: `localhost`)
   - `DB_NAME` (default: `aegisnet`)
   - `DB_USER` (default: `root`)
   - `DB_PASS` (default: empty)
3. No build step — edit PHP/HTML/JS files directly.

## Architecture

This is a **multi-module inventory management application** (products, materials, orders, BOMs) with server-rendered HTML and fetch()-based client interactions.

### File naming convention

Each module follows a strict naming pattern. For a module named `foo`:

| File | Purpose |
|------|---------|
| `foo.php` | Main page — HTML/JS UI with Bootstrap modal forms |
| `foo_list.php` | Returns JSON array of records (GET with optional filter params) |
| `foo_save.php` | Create a new record (POST) |
| `foo_update.php` | Update an existing record (POST) |
| `foo_delete.php` | Delete a record (POST) |
| `foo_details.php` | Return single record as JSON (GET `?id=`) |
| `foo_export.php` | Stream a CSV download |

### Shared includes

- `includes/db.php` — PDO connection (`$pdo`)
- `includes/auth.php` — `require_page_login()`, `require_login()`, `generate_csrf_token()`, `validate_csrf_token()`

Every page that requires authentication calls `require_page_login()` at the top. Every data-mutating endpoint calls `require_login()` and validates the CSRF token.

### Database schema (7 tables)

- `users` — session-based auth (username, password_hash, role)
- `materials` — raw materials with stock, supplier, warehouse_location, is_active
- `products` — finished goods with many typed specification columns
- `product_specifications` — optional key/value specs linked to a product
- `boms` — versioned Bill of Materials linking products to materials (unique on `product_id, material_id, version`)
- `orders` — customer orders with status flags (versendet, verpackt, in_produktion, offen)

### API response format

All `*_list.php`, `*_details.php`, `*_save.php`, `*_update.php`, `*_delete.php` endpoints return JSON:
```json
{ "success": true, "message": "..." }
```
or on error:
```json
{ "success": false, "message": "Error description" }
```

### Frontend conventions

- Bootstrap modals are used for all add/edit forms (IDs: `addModal`, `editModal`)
- Tables reload by calling the module's `*_list.php` endpoint and re-rendering rows via `innerHTML`
- CSV import is handled client-side with `FileReader`; export triggers a redirect to `*_export.php`
- Order rows are color-coded: green = fully shipped (`versendet == menge`), brown = fully packed (`verpackt == menge`)

## Security model

- All DB queries use PDO prepared statements
- CSRF token stored in `$_SESSION['csrf_token']`; validated on every mutating request
- Passwords use `password_hash` / `password_verify`
- Output is escaped with `htmlspecialchars()` wherever user data is rendered
