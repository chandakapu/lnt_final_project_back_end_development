# PT Londo Bell - Web Product Inventory Application
## LnT Final Project (Back-End Development)

This is the final back-end development project for **PT Londo Bell**, featuring a web-based product inventory and sales management application built with **Laravel 11**, **SQLite**, and **Tailwind CSS**.

The application operates with two distinct user roles:
1. **Admin**: Manages categories and products (Full CRUD with image upload and validation).
2. **User**: Views the product catalog, manages a shopping cart, and generates invoices with order/shipping validation.

---

## 🚀 Key Features

### 🔐 1. Authentication & Role-Based Middleware
- **User Self-Registration**: Public sign-up validation rules:
  - **Nama Lengkap**: Required, string, 3 to 40 characters.
  - **Email**: Required, valid email format, must use `@gmail.com` domain.
  - **Password**: Required, 6 to 12 characters.
  - **Nomor Handphone**: Required, string, must start with `08`.
- **Admin Accounts**: Admins cannot register publicly and must be pre-populated manually in the database (available via default DB Seeders).
- **Access Control Middleware**: Standard users attempting to access admin dashboards/CRUD panels are automatically intercepted by middleware and redirected to the customer product catalog page with an error warning.

### 📦 2. Admin Operations (CRUD)
- **Category Management**: Categories represent classifications for the products in stock.
- **Product Management**: Add, view, edit, and delete products, with:
  - **Nama Barang**: Required string, 5 to 80 characters.
  - **Harga Barang**: Required integer, displays in the UI with a `Rp.` currency prefix.
  - **Jumlah Barang**: Required integer (stock level).
  - **Foto Barang**: Image upload (accepted formats: `jpeg, png, jpg, gif, webp` up to 2MB).
- **One-to-Many Relationship**: Every product belongs to a specific Category.

### 🛒 3. User Catalog & Cart (Transaction Flow)
- **Product Catalog**: Shows categories, product names, formatted prices (starting with `Rp.`), stock status, and product images.
- **Add to Cart**: Users can add products to their active shopping cart, increment/decrement quantities, and delete items.
- **Out-of-Stock Validation**:
  - Prevent adding to cart if the item is out of stock. Shows warning: `"Barang sudah habis, silakan tunggu hingga barang di-restock ulang"`.
  - Prevent purchasing quantity greater than the available stock.

### 📄 4. Invoicing & Checkout
- **Checkout Details**: Users enter their shipping details:
  - **Alamat Pengiriman**: Required string, 10 to 100 characters.
  - **Kode Pos**: Required, exactly 5 digits.
- **Subtotal & Total Calculations**: Calculates the subtotal for each item (Price × Quantity) and sums the final total.
- **Automated Invoice Number**: Invoice numbers are auto-generated dynamically using the pattern: `INV-YYYYMMDD-XXXX` (where `XXXX` is a 4-digit sequential count for the day).
- **Stock Decrementation**: Confirming the checkout automatically decreases product stocks.
- **Print/Display Invoice**: A dedicated invoice screen is provided to review the order.

---

## 🛠️ Technology Stack
- **Backend Framework**: Laravel 11.x (PHP 8.2+)
- **Database Engine**: SQLite
- **Frontend Utility**: Tailwind CSS (compiled via Vite)
- **Authentication Starter**: Laravel Breeze (Blade templates)

---

## 📁 Key File Map
- **Routing**: `routes/web.php`
- **Middleware**: `app/Http/Middleware/AdminMiddleware.php`
- **Models**:
  - `app/Models/User.php`
  - `app/Models/Product.php`
  - `app/Models/Category.php`
  - `app/Models/Invoice.php`
  - `app/Models/InvoiceItem.php`
- **Controllers**:
  - **Admin**:
    - `app/Http/Controllers/Admin/CategoryController.php`
    - `app/Http/Controllers/Admin/ProductController.php`
    - `app/Http/Controllers/Admin/DashboardController.php`
  - **Catalog & Checkout**:
    - `app/Http/Controllers/Catalog/CatalogController.php`
    - `app/Http/Controllers/Catalog/CartController.php`
    - `app/Http/Controllers/Catalog/InvoiceController.php`
- **Validation Requests**:
  - `app/Http/Requests/StoreProductRequest.php`
  - `app/Http/Requests/UpdateProductRequest.php`
  - `app/Http/Requests/StoreInvoiceRequest.php`

---

## 📥 Setup & Installation

Follow these steps to run the application locally on your machine.

### 📋 Prerequisites
- **PHP** >= 8.2
- **Composer** (PHP Package Manager)
- **Node.js** & **NPM**
- **SQLite3**

### 💻 Step-by-Step Guide

1. **Navigate to the Backend Directory**
   ```bash
   cd lnt_final_project_back_end_development
   ```

2. **Install Composer Dependencies**
   ```bash
   composer install
   ```

3. **Install Node/NPM Dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   Copy the environment variables template:
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Initialize the SQLite Database**
   Ensure an empty SQLite file is present in the database directory:
   ```bash
   touch database/database.sqlite
   ```
   *(Note: Ensure your `.env` is configured to use `DB_CONNECTION=sqlite` with no other default DB settings interfering.)*

7. **Run Database Migrations and Seeders**
   This sets up the tables and creates the Admin account, sample categories, and mock products:
   ```bash
   php artisan migrate --seed
   ```

8. **Link Storage for Product Images**
   Ensure images uploaded to `storage/app/public` are accessible in the web root:
   ```bash
   php artisan storage:link
   ```

9. **Compile Assets (Vite)**
   Start Vite to bundle and compile frontend styles and assets:
   ```bash
   npm run dev
   ```

10. **Start the Laravel Development Server**
    In a new terminal window:
    ```bash
    php artisan serve
    ```
    Open your browser and navigate to `http://127.0.0.1:8000`.

---

## 🔑 Login Credentials

### Admin Account (Pre-seeded)
- **Email**: `admin@gmail.com`
- **Password**: `admin123`

### Customer User
- You can register a new customer account directly from the register page using any valid `@gmail.com` email address, full name between 3-40 characters, password between 6-12 characters, and a phone number starting with `08`.

---

## 🧪 Running Tests
To verify all configurations, routing, and controller rules against the default testing suites:
```bash
php artisan test
```
