# UMKM Management System

A web-based platform for managing UMKM (Micro, Small, and Medium Enterprises) and local products, built with Laravel 12.

## Features

- **Public Access**:
  - Search products by Name, Category, or UMKM.
  - Browse latest products.
  - View product details (Image, Price, Stock, UMKM).

- **Admin Module**:
  - Dashboard with statistics (Total UMKMs, Products, Categories).
  - Manage Categories (CRUD).
  - Manage UMKMs (View, Delete).
  - Manage Users (via Seeder/Database).

- **UMKM Owner Module**:
  - Register UMKM Profile (Name, Address, Contact).
  - Manage Products (CRUD, Image Upload).
  - Assign Categories to Products.

## Installation

1.  **Clone the repository**
    ```bash
    git clone <repository_url>
    cd umkm-app
    ```

2.  **Install PHP Dependencies**
    ```bash
    composer install
    ```

3.  **Setup Environment**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your database settings in `.env` (default is SQLite).*

4.  **Run Migrations & Seeders**
    ```bash
    # Fresh install with Admin Account
    php artisan migrate:fresh --seed --seeder=AdminSeeder
    ```
    *Default Admin Credentials:*
    - Email: `admin@example.com`
    - Password: `password`

5.  **Link Storage**
    ```bash
    php artisan storage:link
    ```

6.  **Install & Build Frontend**
    ```bash
    npm install
    npm run build
    ```

7.  **Run Server**
    ```bash
    php artisan serve
    ```

## Usage

- **Admin**: Login with `admin@example.com`. Access `/admin/dashboard` to manage categories and UMKMs.
- **UMKM Owner**: Register a new account. Go to Dashboard -> Register UMKM. Then start adding products.
- **Public**: Visit the homepage to search and browse products.

## Tech Stack
- Laravel 12
- Tailwind CSS (Breeze)
- MySQL / SQLite
