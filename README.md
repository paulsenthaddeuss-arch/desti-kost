# DestiKost — Boarding House Room Registration & Management System (Laravel 11)

An end-to-end web application built specifically for managing a single boarding house property (**DestiKost**). **Users / Tenants (`penyewa`)** can browse real-time room availability and submit room registrations, while the **Admin (`admin`)** manages rooms, registrations, payment verification, contracts, maintenance complaints, and monthly revenue reports.

---

## Features by Role

### 1. Public & User / Tenant (`penyewa`)
- **Authentication:** Registration & Login powered by Laravel Breeze.
- **DestiKost Landing Page (`/`):** Displays DestiKost profile, general shared facilities, tenant reviews, and a searchable/filterable **Room Catalog** (by keyword, room type, availability status, price range, and room facilities).
- **Room Details (`/kamar/{room}`):** View room specifications, monthly rate, room facilities, and DestiKost shared facilities.
- **Room Registration Form (`/penyewa/booking/{room}`):** Choose start date, rental duration (1–24 months), notes, and preview live estimated total price.
- **My Rentals / Sewa Saya (`/penyewa/sewa-saya`):**
  - Track registration status (`pending`, `approved`, `rejected`, `cancelled`).
  - View and print auto-generated invoices (`INV-YYYYMMDD-XXXX`).
  - Upload payment proof (`JPG`, `JPEG`, `PNG`, `PDF`, max 2 MB) stored on the `public` disk.
  - Submit room maintenance complaints (`open` → `in_progress` → `resolved`) during active contracts.
  - Submit 1–5 star ratings and reviews after a rental contract is completed.

### 2. Admin / DestiKost Manager (`admin`)
- **Admin Dashboard (`/admin/dashboard`):** Live overview of available/occupied rooms, pending registrations, pending payment verifications, active tenants, open complaints, and monthly revenue.
- **DestiKost Profile (`/admin/profil-kos`):** Update property name, address, city, gender type, description, main photo, and general facilities.
- **Room Management (`/admin/rooms`):** Full CRUD for DestiKost rooms (room number, type, monthly rate, status `tersedia/terisi/maintenance`, photo, and room facilities).
- **Facility Management (`/admin/facilities`):** Full CRUD for shared (`umum`) and room (`kamar`) facilities.
- **Registration Approval (`/admin/bookings`):** Approve (auto-issues `INV-YYYYMMDD-XXXX`), reject with reason, or cancel registrations.
- **Payment Verification (`/admin/payments`):** Inspect uploaded transfer proofs, verify payments (automatically activates lease contract `KTR-YYYYMMDD-XXXX` and marks room as `terisi`), or reject invalid proofs.
- **Contract & Complaint Management (`/admin/rentals`, `/admin/complaints`):** Mark contracts completed (returning rooms to `tersedia`) and resolve tenant maintenance complaints.
- **User Management & Monthly Revenue Reports (`/admin/users`, `/admin/reports`):** Manage Admin/Tenant accounts and view yearly/monthly verified income breakdowns.

---

## Tech Stack

- **Backend:** Laravel 11 (`11.57.2`), PHP 8.2+ (tested on PHP 8.5.4)
- **Authentication:** Laravel Breeze (`^2.0`) with role middleware (`role:admin`, `role:penyewa`) & Policies
- **Frontend:** Blade Templates, TailwindCSS, Alpine.js, Vite
- **Database:** MySQL / MariaDB (`kos_rental`)

---

## Installation

```bash
# 1. Clone the repository
git clone https://github.com/paulsenthaddeuss-arch/desti-kost.git
cd desti-kost

# 2. Install PHP and JavaScript dependencies
composer install
npm install && npm run build

# 3. Configure environment
cp .env.example .env
php artisan key:generate
# Update DB_DATABASE=kos_rental and MySQL credentials in .env if needed

# 4. Create the MySQL database `kos_rental`, then link storage, migrate & seed
php artisan storage:link
php artisan migrate --seed

# 5. Start the local development server
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## Seeded Demo Accounts

All seeded accounts use the password: **`password`**

| Role | Name | Email | Password |
|---|---|---|---|
| Admin | Admin DestiKost | `admin@destikost.test` | `password` |
| Tenant 1 | Andi Wijaya | `penyewa1@destikost.test` | `password` |
| Tenant 2 | Rina Kusuma | `penyewa2@destikost.test` | `password` |
| Tenant 3 | Dimas Pratama | `penyewa3@destikost.test` | `password` |

`DatabaseSeeder` creates: **1 property (`DestiKost`)**, **10 rooms (`101`–`302`)**, **12 facilities**, and **5 sample booking/payment/contract/complaint/review records**.

---

## Automated Testing

```bash
php artisan test
```

Tests run against an isolated in-memory SQLite database configured in `phpunit.xml` (`27` test cases, `105` assertions passing).

---

## Project Documentation (`docs/`)

- `docs/01_Final_Report.docx` / `.md` — Project Final Report
- `docs/02_Gantt_Chart.xlsx` / `.csv` / `.md` — Project Timeline (Daily, Weekly, and Date Ranges)
- `docs/03_Testing_Scenario.xlsx` / `.csv` / `.docx` — QA Testing Matrix (412 test cases)
- `docs/04_User_Manual_How_to_Use.docx` / `.md` — User Manual (How to Use)
- `docs/05_User_Manual_How_to_Install.docx` / `.md` — Installation Manual (How to Install)
- `docs/06_Sequence_Diagram_DestiKost.drawio` — UML Sequence Diagrams (4 flows)
