# Testing Scenario & QA Results — DestiKost

**System Under Test:** DestiKost (Laravel 11 + MySQL / SQLite Testing)  
**Automated Test Suite:** `tests/Feature/BookingPaymentFlowTest.php` + Laravel Breeze Auth Tests  
**Execution Result:** **27 Passed (105 Assertions), 0 Failed**

## Test Case Matrix

| Test ID | Module | Test Scenario | Preconditions | Test Steps | Expected Result | Status |
|---|---|---|---|---|---|---|
| TC-01 | Public Catalog | View DestiKost landing page & rooms | Seeded database (`DestiKost` + 10 rooms) | Navigate to `GET /` | HTTP 200; displays DestiKost info, general facilities, and room list | PASS |
| TC-02 | Public Catalog | Filter rooms by type, status, price, facility | Seeded rooms across types | Select `Deluxe AC` & submit filter on `/` | Only matching `Deluxe AC` rooms displayed | PASS |
| TC-03 | Public Catalog | View room detail page | Room `101` exists | Click `Detail Kamar` (`/kamar/{room}`) | Displays room price, description, room & kos facilities | PASS |
| TC-04 | Authentication | Tenant registers new account | Guest user | Submit `/register` with name, email, phone, password | Account created with `role = penyewa`, redirected to `/penyewa/sewa-saya` | PASS |
| TC-05 | Authentication | Admin login redirect | Admin account exists | Login via `/login` using `admin@destikost.test` | Authenticated and redirected to `/admin/dashboard` | PASS |
| TC-06 | Authentication | Tenant login redirect | Tenant account exists | Login via `/login` using `penyewa1@destikost.test` | Authenticated and redirected to `/penyewa/sewa-saya` | PASS |
| TC-07 | Authorization | Tenant blocked from Admin pages | Logged in as `penyewa` | Request `GET /admin/dashboard`, `/admin/rooms`, `/admin/bookings` | HTTP `403 Forbidden` returned | PASS |
| TC-08 | Room Booking | Submit room registration | Logged in as `penyewa`; Room `tersedia` | Fill start date, duration `2` months, notes; submit `POST /penyewa/booking` | `RoomApplication` created (`status = pending`, `total_price = 2 * price`) | PASS |
| TC-09 | Room Booking | Prevent booking unavailable room | Room status is `terisi` or `maintenance` | Attempt `POST /penyewa/booking` for occupied room | Validation error returned; booking rejected | PASS |
| TC-10 | Room Booking | Tenant cancels pending booking | Booking status is `pending` | Click `Batalkan` (`PATCH /penyewa/booking/{id}/cancel`) | Booking status updated to `cancelled` | PASS |
| TC-11 | Admin Booking | Admin approves booking & generates invoice | Logged in as `admin`; booking `pending` | Click `Setujui` (`PATCH /admin/bookings/{id}/approve`) | Booking `approved`; `Payment` auto-created with `INV-YYYYMMDD-XXXX` & `unpaid` | PASS |
| TC-12 | Admin Booking | Admin rejects booking with reason | Logged in as `admin`; booking `pending` | Click `Tolak`, enter `rejection_reason`, submit | Booking `rejected`; reason visible to tenant on `Sewa Saya` | PASS |
| TC-13 | Payment | Tenant views printable invoice | Approved booking with `Payment` | Click `Lihat Invoice` (`/penyewa/invoice/{id}`) | Displays `INV-YYYYMMDD-XXXX`, tenant, room, and total amount | PASS |
| TC-14 | Payment | Tenant uploads payment proof | Payment status `unpaid` or `rejected` | Select payment method, upload `.jpg`/`.png`/`.pdf` (≤2MB), submit | File saved on `public` disk (`payments/...`), status becomes `pending` | PASS |
| TC-15 | Admin Payment | Admin verifies payment & activates rental | Payment status `pending` with proof | Click `Verifikasi & Aktifkan Sewa` (`PATCH /admin/payments/{id}/verify`) | Payment `verified`; `Rental` created (`active`, `KTR-...`); room becomes `terisi` | PASS |
| TC-16 | Admin Payment | Admin rejects invalid payment proof | Payment status `pending` | Click `Tolak Bukti` (`action = reject`) | Payment status `rejected`; tenant can re-upload proof | PASS |
| TC-17 | Rental & Review | Block review before contract completes | Rental status is `active` | Attempt `POST /penyewa/rentals/{id}/review` | Blocked with error flash; no row inserted into `reviews` | PASS |
| TC-18 | Rental & Review | Complete contract & submit review | Rental status is `active` | Admin clicks `Selesaikan Kontrak`; Tenant submits rating `5` & comment | Rental `completed`, room returns to `tersedia`, review saved & shown publicly | PASS |
| TC-19 | Complaints | Tenant submits room complaint & Admin resolves | Active rental exists | Tenant submits complaint; Admin updates status to `resolved` with notes | Complaint saved (`open`), then updated to `resolved` with `resolved_at` | PASS |
| TC-20 | Admin CRUD | Manage DestiKost profile, rooms, facilities, users, reports | Logged in as `admin` | Access `/admin/profil-kos`, CRUD `/admin/rooms`, `/admin/facilities`, `/admin/users`, `/admin/reports` | All pages return HTTP 200 and persist changes accurately | PASS |
