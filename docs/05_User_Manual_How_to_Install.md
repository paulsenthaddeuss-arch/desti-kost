# User Manual — How to Install DestiKost

**Project:** DestiKost — Boarding House Room Registration & Management System (Laravel 11)  
**Repository:** `https://github.com/paulsenthaddeuss-arch/desti-kost`

---

## 1. System Prerequisites

Ensure the following software is installed on your machine:
- **PHP >= 8.2** (tested on PHP 8.5.4) with extensions: `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`
- **Composer** (v2.x)
- **Node.js >= 18** & **npm**
- **MySQL 8.0+ or MariaDB 10.4+** (e.g., via XAMPP Control Panel)
- **Git**

---

## 2. Step-by-Step Installation

### Step 1: Clone the Repository
```bash
git clone https://github.com/paulsenthaddeuss-arch/desti-kost.git
cd desti-kost
```

### Step 2: Install PHP & Frontend Dependencies
```bash
composer install
npm install
npm run build
```

### Step 3: Configure Environment Variables
Copy `.env.example` to `.env` and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```
*(On Windows Command Prompt, use `copy .env.example .env`.)*

Open `.env` and ensure your MySQL credentials match your local server:
```env
APP_NAME="DestiKost"
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kos_rental
DB_USERNAME=root
DB_PASSWORD=
DB_COLLATION=utf8mb4_unicode_ci
```

### Step 4: Create the Database
1. Start **MySQL** in XAMPP Control Panel (or your local MySQL service).
2. Create an empty database named `kos_rental` using phpMyAdmin or the MySQL CLI:
```sql
CREATE DATABASE IF NOT EXISTS kos_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 5: Link Storage, Run Migrations & Seed Sample Data
```bash
php artisan storage:link
php artisan migrate --seed
```
This creates all 11 tables and seeds:
- **1 Admin** (`admin@destikost.test` / `password`)
- **3 Tenants** (`penyewa1@destikost.test` – `penyewa3@destikost.test` / `password`)
- **1 Property (`DestiKost`)**, **10 Rooms (`101`–`302`)**, **12 Facilities**, and **5 sample transactions**

### Step 6: Run the Application
```bash
php artisan serve
```
Open your browser and visit `http://127.0.0.1:8000`.

### Step 7: Verify with Automated Tests (Optional)
```bash
php artisan test
```
Tests run against an isolated in-memory SQLite database configured in `phpunit.xml` so your `kos_rental` MySQL data remains untouched.

---

## 3. Troubleshooting

- **Unknown collation `utf8mb4_0900_ai_ci` on MariaDB / XAMPP:**  
  Ensure `DB_COLLATION=utf8mb4_unicode_ci` is set in `.env` (already configured in `.env.example` and `config/database.php`).
- **Uploaded images or payment proofs do not appear:**  
  Verify the symbolic link `public/storage` exists by re-running `php artisan storage:link`.
- **Composer security-advisory block on Laravel 11:**  
  `composer.json` already configures `"audit": { "block-insecure": false }` so Laravel 11 installs cleanly on Composer 2.9+.
- **PHP 8.5 `PDO::MYSQL_ATTR_SSL_CA` deprecation notices:**  
  Already suppressed cleanly in `public/index.php` and `artisan`.
