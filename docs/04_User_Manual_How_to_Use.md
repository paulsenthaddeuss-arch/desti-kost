# User Manual — How to Use DestiKost

**Application:** DestiKost — Boarding House Room Registration & Management System  
**Local URL:** `http://127.0.0.1:8000`

---

## 1. Demo Accounts (Seeded Data)

All seeded accounts use password: **`password`**

| Role | Email | Purpose |
|---|---|---|
| **Admin (DestiKost Manager)** | `admin@destikost.test` | Manage DestiKost profile, rooms, bookings, payments, contracts, complaints, users, and reports |
| **Tenant 1 (`penyewa`)** | `penyewa1@destikost.test` | Sample tenant with completed review & unpaid invoice |
| **Tenant 2 (`penyewa`)** | `penyewa2@destikost.test` | Sample tenant with active room (`103`), open complaint, and pending booking |
| **Tenant 3 (`penyewa`)** | `penyewa3@destikost.test` | Sample tenant with pending payment verification |

---

## 2. Guide for User / Tenant (`penyewa`)

### 2.1 Browse & Filter Rooms
1. Open the home page (`/`). You will see the **DestiKost** profile, shared facilities, tenant reviews, and the room catalog.
2. Use the search and filter bar to filter by **Cari Kamar** (room number/keyword), **Tipe Kamar** (Standard, Deluxe AC, VIP Suite, VIP Balkon), **Status** (`Tersedia`, `Terisi`, `Maintenance`), or **Fasilitas Kamar**.
3. Click **Detail Kamar** on any room card to inspect room photos, monthly rate, room facilities, and DestiKost general facilities.

### 2.2 Register & Log In
1. Click **Daftar** in the top navigation bar (`/register`).
2. Fill in **Nama Lengkap**, **Email**, **Nomor WhatsApp / HP**, and **Kata Sandi**, then click **Daftar**.
3. Alternatively, click **Masuk** (`/login`) to sign in with an existing account. After signing in, you are redirected to **Sewa Saya** (`/penyewa/sewa-saya`).

### 2.3 Submit a Room Registration (Booking)
1. On an available (`tersedia`) room card or detail page, click **Daftar Kamar** / **Ajukan Pendaftaran Kamar**.
2. Choose **Tanggal Mulai Sewa** (start date) and **Durasi Sewa (Bulan)** (1–24 months). The estimated total cost updates automatically.
3. Optionally enter **Catatan untuk Admin DestiKost**, then click **Kirim Pendaftaran Kamar**.
4. Your booking status begins as **`pending`** on the **Sewa Saya** page. You may cancel a `pending` booking anytime using **Batalkan**.

### 2.4 View Invoice & Upload Payment Proof
1. Once the Admin approves your booking, the status becomes **`approved`** and an invoice (`INV-YYYYMMDD-XXXX`) is generated automatically.
2. On **Sewa Saya**, click **Lihat Invoice** to view or print (`Cetak Invoice`) your billing statement.
3. Click **Upload Bukti Bayar**, choose **Metode Pembayaran** (`Transfer Bank`, `QRIS`, or `E-Wallet`), upload your payment receipt (`.jpg`, `.jpeg`, `.png`, or `.pdf`, max 2 MB), and click **Kirim Bukti Pembayaran**.
4. The payment status becomes **`pending`** until verified by the Admin.

### 2.5 Active Contract, Complaints & Post-Rental Reviews
- **Report a Complaint:** While your lease contract (`KTR-YYYYMMDD-XXXX`) is **`active`**, use the **Laporkan Keluhan Fasilitas / Perbaikan** form under your contract card on **Sewa Saya** to submit an issue title and description. You can track its progress (`open` → `in progress` → `resolved`) and read Admin resolution notes.
- **Submit a Review:** Once the Admin marks your contract as **`completed`**, the **Beri Rating & Ulasan Kos** form appears on **Sewa Saya**. Select a rating (1–5 stars) and write a comment; it will be displayed on the DestiKost home page.

---

## 3. Guide for Admin (`admin`)

### 3.1 Dashboard Overview
Log in with `admin@destikost.test` to access **Dashboard** (`/admin/dashboard`), which displays:
- Available vs. total rooms and occupied room count
- Pending room registrations and pending payment proof verifications
- Active tenants and unresolved complaints
- Monthly and cumulative verified revenue

### 3.2 Manage DestiKost Profile & General Facilities
1. Click **Profil Kos** (`/admin/profil-kos`) to update DestiKost's name, city, gender type (`Campur`, `Putra`, `Putri`), address, description, main photo, and general facilities (`WiFi`, `CCTV`, `Dapur Bersama`, etc.).
2. Click **Fasilitas** (`/admin/facilities`) to add or remove master facilities (`Fasilitas Kamar` or `Fasilitas Umum Kos`).

### 3.3 Manage Rooms
1. Click **Kamar** (`/admin/rooms`) to search, filter, create, edit, or delete rooms.
2. Click **+ Tambah Kamar** to set room number, type, monthly rate (Rp), status (`Tersedia`, `Terisi`, `Maintenance`), description, photo, and room facilities.

### 3.4 Approve / Reject Room Registrations
1. Open **Pendaftaran** (`/admin/bookings`).
2. For `pending` registrations:
   - Click **Setujui** to approve the booking and automatically issue an `unpaid` invoice (`INV-YYYYMMDD-XXXX`).
   - Click **Tolak**, type a rejection reason, and click **Kirim Penolakan** to reject.
   - Click **Batalkan** to cancel a booking that does not yet have an active contract.

### 3.5 Verify Payments & Manage Contracts
1. Open **Pembayaran** (`/admin/payments`).
2. Click **Lihat Bukti Pembayaran** to inspect the tenant's uploaded transfer receipt.
3. Click **Verifikasi & Aktifkan Sewa** to confirm payment. The system automatically:
   - Marks payment as `verified`
   - Generates an active lease contract (`KTR-YYYYMMDD-XXXX`)
   - Changes the room status to `terisi`
   *(Or click **Tolak Bukti** so the tenant can re-upload a valid proof.)*
4. Open **Kontrak** (`/admin/rentals`) and click **Selesaikan Kontrak** when a tenant finishes their stay. This sets the contract to `completed`, makes the room `tersedia` again, and unlocks the review form for the tenant.

### 3.6 Resolve Complaints, Manage Users & View Revenue Reports
- **Keluhan (`/admin/complaints`):** Update complaint status (`Open`, `Sedang Ditangani`, `Selesai`) and save `Catatan perbaikan`.
- **User (`/admin/users`):** Create, search, edit, or delete Admin and Tenant user accounts.
- **Laporan (`/admin/reports`):** Filter by year to inspect verified transaction counts and monthly revenue totals (January–December).
