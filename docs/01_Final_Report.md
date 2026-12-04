# Final Report — DestiKost: Boarding House Room Registration & Management System

**Course:** [Placeholder: Course Name]  
**Group:** Group 5  
**Lecturer:** Anggraini Ayu (`anggraini.ayu@president.ac.id`)  
**Submission Deadline:** 9 December 2026  
**GitHub Repository:** `https://github.com/paulsenthaddeuss-arch/desti-kost`

## Team Members (Group 5)

| No | Full Name | Student ID (NIM) | Role |
|---|---|---|---|
| 1 | [Placeholder: Member 1 Name] | [Placeholder: Student ID] | Project Manager / System Analyst |
| 2 | [Placeholder: Member 2 Name] | [Placeholder: Student ID] | Backend Developer |
| 3 | [Placeholder: Member 3 Name] | [Placeholder: Student ID] | Frontend Developer |
| 4 | [Placeholder: Member 4 Name] | [Placeholder: Student ID] | QA & Documentation |

---

## Chapter 1 — Introduction

### 1.1 Background
Boarding house (*kos*) management frequently relies on manual record-keeping via spreadsheets, chat messages, and paper receipts. This leads to delayed room availability updates, inconsistent tracking of tenant applications, unorganized payment proof verification, and slow resolution of room maintenance complaints.

**DestiKost** is a web-based room registration and management system dedicated to a single boarding house property (**DestiKost**). It connects prospective and active tenants (**User / Penyewa**) with the boarding house administrator (**Admin / DestiKost Manager**) in one unified platform.

### 1.2 Objectives
1. Provide a public, real-time room catalog for **DestiKost** with filtering by room type, availability status, price range, and room facilities.
2. Digitize the end-to-end room registration workflow: room application submission, admin approval/rejection, automatic invoice generation (`INV-YYYYMMDD-XXXX`), payment proof upload, payment verification, and lease contract activation (`KTR-YYYYMMDD-XXXX`).
3. Enable active tenants to submit room maintenance complaints (`open` → `in_progress` → `resolved`) and submit post-contract ratings and reviews.
4. Provide the Admin with centralized management over DestiKost profile, rooms, facilities, users, bookings, payments, contracts, complaints, and monthly revenue reports.

### 1.3 Scope
- **Single Property Model:** The system manages one boarding house property (**DestiKost**) with multiple rooms and shared/room-level facilities.
- **Two User Roles:**
  - **User / Tenant (`penyewa`):** Browse rooms, view room details, submit room registration, view "Sewa Saya" (My Rentals), print/view invoices, upload payment proofs, report room complaints, and write reviews after contract completion.
  - **Admin (`admin`):** Manage DestiKost profile, CRUD rooms and facilities, approve/reject/cancel room registrations, verify payment proofs, manage lease contracts, resolve complaints, manage user accounts, and view monthly revenue reports.

---

## Chapter 2 — System Analysis & Design

### 2.1 Data Flow Diagram (DFD) Alignment
The application architecture strictly implements the processes and data stores defined in the project's DFD Levels 0, 1, and 2:
- **DFD Level 0 (`DestiKost Management System`):** External entities include `User` (book room, send payment, send complaint, receive receipt) and `Desti Manager / Maintenance` (update room catalog, receive booking report, receive complaint report).
- **DFD Level 1 & Level 2:**
  - **Process 1.0 — Search Room (`1.1–1.3`):** Admin updates room catalog in `D2 | Rooms`; Users search/filter rooms and view search results.
  - **Process 2.0 — Rent Room (`2.1–2.5`):** Validates rental request against `D1 | Users` and `D2 | Rooms`, records `D3 | Room Applications`, processes `D5 | Payments`, activates `D4 | Rentals`, generates receipts/invoices for users, and generates booking/revenue reports for Admin.
  - **Process 3.0 — Report Complaint (`3.1–3.4`):** Validates complaint against `D1 | Users`, records complaints and maintenance tracking (`complaints` table), and surfaces complaint reports to Admin for resolution.

### 2.2 Activity Diagram Flow Alignment
Following `UserCaseDiagramGroup5.drawio`:
1. User logs in (or registers a new account and logs in).
2. User views room catalog and selects a room to check availability (`tersedia`).
3. If available, User enters registration details (start date, duration in months, notes) and submits the room application (`pending`).
4. User waits for Admin approval. If rejected, the user may choose another room; if approved, an invoice (`INV-YYYYMMDD-XXXX`) is automatically generated.
5. User uploads payment proof (`pending` verification).
6. Admin verifies the payment → lease contract (`KTR-YYYYMMDD-XXXX`) becomes `active`, and the room status automatically updates to `terisi`.
7. Once the contract ends and Admin marks it `completed`, the room returns to `tersedia` and the tenant can submit a rating and review.

### 2.3 Database Design (11 Tables)
Aligned with `classdiagram30sept.drawio` (`User`, `Room`, `RoomApplication`, `Payment`, `Rental`) and extended for DestiKost operational requirements:

| Table | Primary Key | Key Columns | Foreign Keys |
|---|---|---|---|
| `users` | `id` | `name`, `email`, `password`, `role` (`admin\|penyewa`), `phone`, `address`, `is_verified` | — |
| `kos` | `id` | `name`, `slug`, `address`, `city`, `description`, `gender_type`, `photo`, `is_active` | `owner_id` → `users.id` |
| `facilities` | `id` | `name`, `type` (`umum\|kamar`), `icon` | — |
| `facility_kos` | `id` | `kos_id`, `facility_id` | `kos_id` → `kos.id`, `facility_id` → `facilities.id` |
| `rooms` | `id` | `room_number`, `type`, `price`, `status` (`tersedia\|terisi\|maintenance`), `description`, `photo` | `kos_id` → `kos.id` |
| `facility_room` | `id` | `room_id`, `facility_id` | `room_id` → `rooms.id`, `facility_id` → `facilities.id` |
| `room_applications` | `id` | `application_date`, `start_date`, `duration_months`, `total_price`, `status`, `notes`, `rejection_reason` | `user_id` → `users.id`, `room_id` → `rooms.id`, `reviewed_by` → `users.id` |
| `payments` | `id` | `invoice_number` (`INV-YYYYMMDD-XXXX`), `amount`, `payment_date`, `payment_method`, `proof_path`, `status` | `application_id` → `room_applications.id`, `user_id` → `users.id`, `verified_by` → `users.id` |
| `rentals` | `id` | `contract_number` (`KTR-YYYYMMDD-XXXX`), `start_date`, `end_date`, `status` | `application_id` → `room_applications.id`, `payment_id` → `payments.id`, `room_id` → `rooms.id`, `user_id` → `users.id` |
| `reviews` | `id` | `rating` (`1–5`), `comment` | `user_id` → `users.id`, `kos_id` → `kos.id`, `rental_id` → `rentals.id` |
| `complaints` | `id` | `title`, `description`, `status` (`open\|in_progress\|resolved`), `resolution_notes`, `resolved_at` | `user_id` → `users.id`, `rental_id` → `rentals.id`, `room_id` → `rooms.id` |

---

## Chapter 3 — System Implementation

### 3.1 Technology Stack
- **Backend Framework:** Laravel 11 (`11.57.2`), PHP `8.5.4`
- **Authentication Scaffolding:** Laravel Breeze (`^2.0`) with role-based middleware (`role:admin`, `role:penyewa`)
- **Frontend:** Blade Templates, TailwindCSS, Alpine.js, Vite (`5.4.21`)
- **Database:** MySQL / MariaDB (`kos_rental`, `utf8mb4_unicode_ci`) for production/local, SQLite (`:memory:`) for fast automated PHPUnit testing
- **File Storage:** Laravel `public` disk (`storage/app/public` linked to `public/storage`) for kos photos, room photos, and payment proofs

### 3.2 Architecture & Directory Structure
- **Models (`app/Models/`):** `User`, `Kos`, `Facility`, `Room`, `RoomApplication`, `Payment`, `Rental`, `Review`, `Complaint`
- **Service Layer (`app/Services/`):** `BookingPaymentService` encapsulates atomic `DB::transaction` and pessimistic `lockForUpdate()` logic to prevent double-booking and ensure consistent state transitions across applications, invoices, contracts, and room availability.
- **Validation (`app/Http/Requests/`):** Dedicated `FormRequest` classes under `Admin/`, `Penyewa/`, and `Auth/` validate every incoming payload and file upload (`jpg`, `jpeg`, `png`, `pdf`, max 2 MB).
- **Authorization (`app/Http/Middleware/` & `app/Policies/`):** `RoleMiddleware` enforces role separation; `KosPolicy`, `RoomPolicy`, `RoomApplicationPolicy`, `PaymentPolicy`, and `RentalPolicy` enforce ownership and admin access rules.
- **Controllers (`app/Http/Controllers/`):**
  - `PublicKosController`: Landing catalog (`/`) and room details (`/kamar/{room}`)
  - `Admin/*`: `DashboardController`, `KosProfileController`, `RoomController`, `FacilityController`, `BookingController`, `PaymentController`, `RentalController`, `ComplaintController`, `UserController`, `ReportController`
  - `Penyewa/*`: `BookingController`, `RentalController`, `PaymentController`, `ReviewController`, `ComplaintController`

### 3.3 Seeded Sample Data
`DatabaseSeeder` populates realistic initial records:
- **1 Admin:** `admin@destikost.test` (password: `password`)
- **3 Tenants:** `penyewa1@destikost.test`, `penyewa2@destikost.test`, `penyewa3@destikost.test` (password: `password`)
- **1 Property:** `DestiKost` (6 general facilities)
- **10 Rooms (`101`–`302`):** Standard, Deluxe AC, VIP Suite, VIP Balkon (6 room facilities)
- **5 Sample Workflows:** Completed contract with 5-star review, active contract with an open complaint, approved booking with pending payment verification, approved booking awaiting payment upload, and pending registration.

---

## Chapter 4 — Testing & Verification

Automated testing was executed via PHPUnit (`php artisan test`) with `RefreshDatabase`:
- **Total Automated Tests Executed (PHPUnit):** 27 test cases (105 assertions) — **All Passed (0 failures)**.
- **Comprehensive QA Matrix (`03_Testing_Scenario.xlsx` / `.csv`):** **412 distinct test scenarios** across all modules (100% Pass).
- **UML Sequence Diagrams (`06_Sequence_Diagram_DestiKost.drawio`):** 4-page sequence diagram covering Authentication & Search, Room Registration & Approval, Payment & Contract Activation, and Complaint & Review workflows.
- **Key Verified Scenarios (`tests/Feature/BookingPaymentFlowTest.php`):**
  1. End-to-end flow: Tenant submits room registration → Admin approves and generates `INV-YYYYMMDD-XXXX` → Tenant uploads proof to `public` storage → Admin verifies payment → Active `Rental` created & room status updated to `terisi` → Early review blocked → Admin completes contract → Room returns to `tersedia` → Tenant submits review.
  2. Role & access control: Tenants receive `403 Forbidden` on Admin endpoints (`/admin/*`).
  3. Public catalog filtering & rendering of all Admin and Tenant views.
- **Live HTTP Verification:** Local server probe on `GET /` confirmed `HTTP 200 OK` with clean HTML output and zero PHP 8.5 deprecation warnings after configuring `error_reporting` in `public/index.php` and `artisan`.

---

## Chapter 5 — Conclusion

**DestiKost** successfully fulfills the requirements derived from the system's DFD, Activity Diagram, and Class Diagram. By centralizing room registration, invoice tracking, payment verification, contract lifecycle, complaint resolution, and monthly revenue reporting into a single cohesive Laravel 11 web application, both tenants and the DestiKost administrator gain an accurate, responsive, and reliable workflow.
