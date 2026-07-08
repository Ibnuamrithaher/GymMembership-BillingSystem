# Gym Billing System 🏋️‍♂️💳

A robust, automated web application built with **Laravel 8** and **Tailwind CSS** designed to streamline gym membership management, automate monthly billing, and handle payments securely.

## 🚀 Key Features

*   **Role-Based Access Control (RBAC)**
    *   **Admin:** Full access to edit, delete, manage plans, and process payments.
    *   **Staff:** Restricted access to view data and register new members (read & create only).
*   **Automated Billing System**
    *   Generates monthly invoices automatically for active members via a background scheduler.
    *   Supports manual triggering with flexible dates: `php artisan billing:generate {date?}`.
*   **Auto-Suspension Monitor**
    *   Automatically detects and suspends members whose subscription end date has passed.
    *   Runs daily via scheduler or manually: `php artisan member:check-status`.
*   **Secure Payment Processing**
    *   Payments are wrapped in **Database Transactions**.
    *   Uses **Pessimistic Locking** (`lockForUpdate()`) to prevent race conditions or double-clicking bugs during payment processing.
*   **High-Performance Searching**
    *   Members and Invoices pages feature instant search functionality.
    *   Search queries are optimized at the database level using **B-Tree Indexes** (on `name`, `phone`, and `invoice_number`) and `LIKE "search%"` syntax to prevent full table scans.
*   **Security Built-in**
    *   Global **Rate Limiting** (Throttle: 60 requests/minute) protects all web routes against spam and brute-force attacks.

## 🛠️ Tech Stack

*   **Framework:** Laravel 8.x (PHP)
*   **Frontend:** Tailwind CSS (via Laravel Mix) & Alpine.js
*   **Database:** MySQL / SQLite
*   **Authentication:** Laravel Breeze

## ⚙️ Installation & Setup

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/yourusername/gym-billing-system.git
    cd gym-billing-system
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your database credentials in the `.env` file.*

4.  **Run Migrations:**
    ```bash
    php artisan migrate
    ```

5.  **Compile Frontend Assets:**
    ```bash
    npm run prod
    ```

6.  **Run the application:**
    ```bash
    php artisan serve
    ```

## 🗓️ Scheduled Tasks (CRON)

To enable the automated billing and member suspension checks, add the following Cron entry to your server to run every minute:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 🧪 Testing

This project includes automated unit and feature tests to ensure the reliability of critical business logic, such as:
*   **Payment Processing**: Verifies that invoices are correctly marked as paid, payments are recorded, and user subscriptions are extended appropriately.
*   **Edge Cases**: Ensures exceptions are thrown correctly (e.g., attempting to pay an already paid invoice).

To run the test suite, use the following command:

```bash
php artisan test
```

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
