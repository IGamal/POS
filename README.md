# Point of Sale (POS) & Inventory Management System

A bilingual (**English / Arabic RTL**) Point of Sale, Inventory, and Order Management web application built with **PHP 8.3** and **Laravel 13**. Designed around clean MVC architecture, server-side permission enforcement, real-time interactive order building, automated stock synchronization, and revenue analytics.

---

## Key Features & Engineering Highlights

### 1. Interactive POS Order & Cart Engine
- **Live Split-Screen Order Builder:** Collapsible category-based product catalog paired with a dynamic order cart and client order history panel.
- **Real-Time Client-Side Calculations (`order.js`):** Add/remove line items, toggle button states (`disabled` when added, restored on removal), adjust quantities, and recalculate line subtotals and formatted grand totals instantaneously with jQuery.
- **Automated Inventory Synchronization:**
  - **Order Creation:** Persists line items via the `order_product` pivot table (`quantity`), computes authoritative `total_price` server-side from `Product::sale_price`, and decrements product `stock`.
  - **Order Update & Deletion:** Restores previously reserved pivot quantities back to `stock` before recalculating or deleting the order, preventing inventory drift.
- **AJAX Order Inspection & Receipt Printing:** Loads order item breakdowns asynchronously via `$.ajax` with a loading indicator into a side panel, with one-click printable receipts (`printThis`).
- **Relational Search:** Filters orders by customer name using Eloquent `whereHas('client', ...)`.

### 2. Executive Dashboard & Sales Analytics
- **Live KPI Counters:** Displays total counts for Categories, Products, Clients, and Users.
- **Monthly Revenue Line Chart:** Aggregates historical order revenue using SQL `YEAR(created_at)` and `MONTH(created_at)` `SUM(total_price)` grouping, rendered interactively with Morris.js.

### 3. Product & Category Inventory Management
- **Dynamic Filtering & Search:** Conditional Eloquent `when()` query scopes filter products by keyword and category with pagination (`appends(request()->query())`).
- **Computed Profit Margin Accessor:** `Product::getProfitPercentAttribute()` (`$appends = ['profit_percent']`) dynamically calculates margin percentage from `purchase_price` and `sale_price`.
- **Media Upload & Storage Lifecycle:** Stores product and user images on Laravel's `public` disk, resolves URLs via Eloquent accessors, renders instant client-side previews via the browser `FileReader` API (`image_preview.js`), and deletes stale files via `getRawOriginal('image')` on update or destroy.
- **Rich-Text Product Descriptions:** Integrates CKEditor localized to the active interface language.
- **Category Cross-Navigation:** Displays per-category product counts and links directly to filtered product views.

### 4. Client CRM & Custom JSON Multi-Phone Validation
- **Multi-Phone Storage:** Casts `Client::$phone` as an `array` to store multiple contact numbers per client in a single schema field.
- **Custom Closure Validation:** Enforces cross-record uniqueness for every submitted phone number (excluding the current client on update) using JSON-aware queries (`whereJsonContains` / `LIKE` matching) alongside `distinct` array validation.

### 5. Role-Based Access Control (RBAC) & User Management
- **Controller-Level Middleware Guards:** Implements Laravel's `HasMiddleware` interface across `CategoryController`, `ProductController`, `ClientController`, `UserController`, and `RoleController` to enforce granular permissions (`create_*`, `read_*`, `update_*`, `delete_*`).
- **Dynamic Role & Permission Builder:** Admins can create and edit custom roles across **24 seeded permissions** spanning 6 modules (`users`, `roles`, `categories`, `products`, `clients`, `orders`).
- **UI-Level Authorization:** Sidebar menus and CRUD action buttons adapt dynamically using Blade `@can` directives.

### 6. Bilingual Localization & Full RTL/LTR Layout Switching
- **English (`en`) & Arabic (`ar`):** Powered by localized route prefixes and custom language dictionaries (`lang/en/site.php`, `lang/ar/site.php`).
- **Automatic Direction & Typography Switching:** Dynamically flips `<html dir="...">`, swaps between LTR and RTL stylesheets (Bootstrap RTL & AdminLTE RTL), and switches typography between `Source Sans Pro` (EN) and `Cairo` (AR).

---

## Technology Stack

### Custom Application Code
| Layer | Technologies & Patterns Used |
| :--- | :--- |
| **Backend** | PHP `^8.3`, Laravel `^13.17`, Resource Controllers, `HasMiddleware`, Eloquent ORM, Accessors & Casts, Custom Closure Validation, Migrations, Factories (`afterCreating` pivot hooks), Seeders |
| **Frontend** | Laravel Blade, HTML5, CSS3, JavaScript (ES6+), jQuery, AJAX (`$.ajax`), Browser `FileReader` API |
| **Database** | SQL (Relational schema with foreign keys and many-to-many pivot table `order_product`) |

### Integrated Packages & UI Libraries
- **Authorization:** [`spatie/laravel-permission`](https://spatie.be/docs/laravel-permission) (`^8.3`)
- **Localization:** [`mcamara/laravel-localization`](https://github.com/mcamara/laravel-localization) (`^2.4`)
- **Auth Scaffolding:** Laravel Breeze (`^2.4`)
- **Admin UI & Plugins:** AdminLTE 2, Bootstrap 3 (LTR/RTL), Morris.js & Raphael.js, CKEditor, Noty, jQuery Number, printThis, iCheck

---

## Database Schema Overview

```text
categories ──< products >──(order_product: quantity)──< orders >── clients
                                                                      
users ──(model_has_roles / permissions via Spatie)── roles ── permissions
```

- **`categories`**: `id`, `name` (unique)
- **`products`**: `id`, `category_id`, `name`, `image`, `purchase_price`, `sale_price`, `stock`
- **`clients`**: `id`, `name`, `phone` (JSON array), `address`
- **`orders`**: `id`, `client_id`, `total_price`, `created_at`
- **`order_product`**: `id`, `order_id`, `product_id`, `quantity`

---

## Project Structure (Custom Modules)

```text
app/
├── Http/Controllers/Dashboard/
│   ├── dashboardcontroller.php    # KPI counters & monthly SQL revenue aggregation
│   ├── CategoryController.php     # Category CRUD + permission middleware
│   ├── ProductController.php      # Product CRUD, search/filter, image lifecycle
│   ├── ClientController.php       # Client CRUD + JSON multi-phone uniqueness validation
│   ├── OrderController.php        # POS order creation, stock sync, AJAX line items
│   ├── UserController.php         # Admin user CRUD + role assignment + image cleanup
│   └── RoleController.php         # Dynamic role & permission assignment CRUD
├── Models/
│   ├── Category.php
│   ├── Product.php                # profit_percent & storage image URL accessors
│   ├── Client.php                 # JSON array phone cast
│   ├── Order.php
│   └── User.php                   # Spatie HasRoles + image accessor
database/
├── migrations/                    # Schema for categories, products, clients, orders, pivot, RBAC
├── factories/                     # OrderFactory with afterCreating multi-item pivot generator
└── seeders/                       # PermissionTableSeeder, CreateAdminUserSeeder, DatabaseSeeder
lang/
├── en/site.php                    # English dashboard & permission translations
└── ar/site.php                    # Arabic dashboard & permission translations
public/dashboard_files/js/custom/
├── order.js                       # Live cart math, AJAX order loader, printThis trigger
└── image_preview.js               # FileReader client-side upload preview
resources/views/
├── layouts/dashboard/             # Main LTR/RTL AdminLTE layout & permission-aware sidebar
└── dashboard/                     # Dashboard, Categories, Products, Clients, Orders, Users, Roles
routes/
└── Dashboard/web.php              # Localized resource & order routes
```

---

## Local Setup & Installation

### Prerequisites
- PHP `>= 8.3`
- Composer
- Node.js & npm
- MySQL / MariaDB *(recommended, as the dashboard sales chart uses SQL `YEAR()` and `MONTH()` functions)*

### Steps

1. **Clone the repository and install dependencies:**
   ```bash
   git clone <your-repo-url>
   cd POS
   composer install
   npm install
   ```

2. **Configure environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL/MariaDB database credentials (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

3. **Run migrations and seed sample data:**
   ```bash
   php artisan migrate --seed
   ```
   This seeds:
   - **24 permissions** and the **`super_admin`** role
   - Default Super Admin account:
     - **Email:** `superAdmin@example.com`
     - **Password:** `123456`
   - Sample dataset via factories: **50 clients**, **10 categories**, **25 products**, and **100 multi-item orders** spanning 5 years for the sales graph.

4. **Link public storage and build assets:**
   ```bash
   php artisan storage:link
   npm run build
   ```

5. **Start the development server:**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000/en/dashboard` or `http://localhost:8000/ar/dashboard`.

---

## License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
