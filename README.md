# Inventory Tracker

A production-ready Inventory Management System featuring a **Laravel 12 API** backend and a **Vue 3 + Vite** frontend.

## ✨ Features

- **Dynamic Sorting**: Real-time sorting for all columns (ID, Type, Brand, Model, Capacity, Quantity).
- **Bulk Excel Upload**: Asynchronous processing via background queues for large datasets.
- **Strict Header Validation**: Synchronous pre-check to ensure Excel files match the required template.
- **Job Resilience**: Automatic retries (3x) with backoff for failed imports.
- **Modern Architecture**: Domain-driven design using `lorisleiva/laravel-actions` and a structured Vue service layer.
- **HTTPS Enforced**: Secure communication across all environments.

## 📋 Prerequisites

- **PHP**: ^8.2 (with JSON, PDO, GD extensions)
- **Composer**: Latest version
- **Node.js**: ^18.x (for Frontend)
- **Database**: MySQL/MariaDB (configured with `cache` and `jobs` tables)

## 🚀 Backend Setup (Laravel)

1.  **Clone & Install**

    ```bash
    git clone https://github.com/ZaiDeveloper/inventory-tracker.git
    cd inventory-tracker
    composer install
    ```

2.  **Environment Setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    _Update `.env` with your database credentials. Ensure `APP_URL` uses `https`._

3.  **Migrations & Seeding**

    ```bash
    php artisan migrate --seed
    ```

    _This creates all tables including `products`, `jobs`, and `cache`._

4.  **Start Services**
    - **API Server:** `php artisan serve`
    - **Queue Worker (Mandatory for Uploads):** `php artisan queue:work`

## 🔄 Queue Setup & Running

This project uses Laravel Queues (Database Driver) to process Excel uploads asynchronously.

1.  **Configuration Check**:
    Ensure your `.env` has:

    ```env
    QUEUE_CONNECTION=database
    ```

2.  **Running the Worker**:
    Open a new terminal and run:

    ```bash
    php artisan queue:work
    ```

    _Or for local development (to auto-reload code changes):_

    ```bash
    php artisan queue:listen
    ```

    ⚠️ **Note**: Without a running queue worker, uploaded Excel files will remain in a "pending" state and will not be processed.

## 🖥️ Frontend Setup (Vue 3)

1.  **Installation**

    ```bash
    cd frontend
    npm install
    ```

2.  **Run Development Server**
    ```bash
    npm run dev
    ```
    _The frontend will typically be available at `http://localhost:5173`._

## 🧪 Testing

```bash
# Run backend feature tests
php artisan test
```

## 📚 API Documentation

A Postman collection is available for testing the API endpoints:

- **File**: `postman/inventory_tracker_api.json`
- **Import**: Import this file into Postman to access pre-configured requests for `List Products` and `Upload Products`.

## 🛠 Tech Stack

- **Backend**: Laravel 12, Eloquent Filter, `maatwebsite/excel`.
- **Frontend**: Vue 3 (Composition API), Vite, TypeScript, Tailwind CSS v4.
- **Processing**: Laravel Queues (Database Driver).

---

Developed by [Zaizainal.com](https://zaizainal.com)
