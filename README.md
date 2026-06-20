
# Shop Admin Panel

A modern e-commerce admin panel built with Laravel 11 and Filament 3, featuring full Role-Based Access Control, media management, and activity logging.

---

## Tech Stack

| Package                          | Purpose                          |
|-----------------------------------|-----------------------------------|
| Laravel 11                       | Core framework                   |
| Filament 3                       | Admin panel framework            |
| Spatie Laravel Permission        | Roles & Permissions              |
| Spatie Laravel Media Library     | Image uploads                    |
| Spatie Laravel Activity Log      | Audit trail / change history     |
| SQLite                           | Default database                 |

---

## Features

- 📊 **Dashboard** — stats overview, order trends chart, latest orders table
- 🛍️ **Product Management** — categories, pricing, stock, multi-image upload
- 📦 **Order Management** — line items, status tracking, automatic totals
- 👥 **Customer Management** — contact info, order history
- 🔐 **Role-Based Access Control** — granular permissions per resource and per action
- 📝 **Activity Log** — full audit trail of who changed what and when
- 🎨 **Clean light-mode UI** — Indigo theme, fully responsive

---

## Installation

```bash
git clone https://github.com/your-username/shop-admin.git
cd shop-admin

composer install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed

php artisan make:filament-user
# Name: Admin
# Email: admin@example.com
# Password: Password123!

php artisan serve
```

Visit `http://localhost:8000/admin`

---

## Roles & Permissions

| Role    | Access                                                              |
|---------|----------------------------------------------------------------------|
| admin   | Full access to all resources (products, orders, customers, users)   |
| manager | Create/edit products, orders, customers (no delete, no user mgmt)   |
| staff   | View-only access (assign permissions as needed)                     |

Permissions are assigned per resource and per action (`view`, `create`, `edit`, `delete`), and enforced directly in each Filament Resource via `canViewAny()`, `canCreate()`, `canEdit()`, and `canDelete()`.

---

## Project Structure
