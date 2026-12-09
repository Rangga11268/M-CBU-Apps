# Arsitektur Database PostgreSQL (7 Tabel Inti)

Database dirancang ringkas namun kuat secara relasional dan mendukung transaksi atomik (*Concurrency Control*) untuk mencegah **double-booking kursi**.

---

## Diagram Relasi (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "membuat"
    BUSES ||--o{ SCHEDULES : "beroperasi"
    ROUTES ||--o{ ROUTE_STOPS : "memiliki titik"
    ROUTES ||--o{ SCHEDULES : "melayani"
    SCHEDULES ||--o{ BOOKINGS : "dipesan"
    BOOKINGS ||--|{ BOOKING_SEATS : "berisi kursi"
    SCHEDULES ||--o{ BOOKING_SEATS : "mengunci kursi"
    BOOKINGS ||--o| PAYMENTS : "dibayar lewat"
```

---

## Detail Tabel

### 1. `users`
Menyimpan data penumpang, agen/kondektur, dan admin.
- `id`, `name`, `email` (unique), `phone`, `password`, `role` (`passenger`, `crew`, `admin`), `avatar_url`, `timestamps`.

### 2. `buses`
Master armada bus beserta konfigurasi denah kursi.
- `id`, `fleet_code` (contoh: `TJ-01`), `plate_number` (contoh: `B 7123 KGA`), `bus_class` (`executive`, `sleeper`, `double_decker`), `total_seats`, `facilities` (JSON: `["AC","Toilet","Makan","USB"]`), `seat_layout` (JSON konfigurasi baris/kolom/toilet/dek), `is_active`, `timestamps`.

### 3. `routes` & `route_stops`
- **`routes`**: `id`, `origin_city`, `destination_city`, `estimated_duration_minutes`, `is_active`.
- **`route_stops`**: `id`, `route_id` (FK), `stop_name` (mis. `Agen Pondok Pinang`), `stop_type` (`pickup` | `dropoff`), `sequence_order`, `offset_minutes` (selisih menit dari jam start), `latitude`, `longitude`.

### 4. `schedules`
Jadwal keberangkatan spesifik per tanggal & jam.
- `id`, `bus_id` (FK), `route_id` (FK), `departure_at` (timestamp), `arrival_estimate_at` (timestamp), `price` (integer), `status` (`scheduled`, `boarding`, `departed`, `arrived`, `cancelled`), `timestamps`.

### 5. `bookings`
Header transaksi pemesanan tiket.
- `id`, `booking_code` (unique, mis. `TJ-20261208-8F2A`), `user_id` (FK), `schedule_id` (FK), `pickup_stop_id` (FK `route_stops`), `dropoff_stop_id` (FK `route_stops`), `total_amount` (integer), `status` (`pending_payment`, `paid`, `checked_in`, `expired`, `cancelled`), `locked_until` (timestamp +15 menit saat dibuat), `qr_token` (string hash unik untuk scan), `timestamps`.

### 6. `booking_seats`
Detail kursi yang dipesan pada jadwal tertentu.
- `id`, `booking_id` (FK cascade), `schedule_id` (FK), `seat_number` (contoh: `1A`, `2B`, `UP-01`), `passenger_name`, `passenger_phone`, `passenger_gender` (`L` | `P`).

> **Aturan Anti Double-Booking (Kritis untuk Penilaian Teknis):**
> - Pasang **Partial Unique Index** di PostgreSQL pada `(schedule_id, seat_number)` atau tangani lewat `DB::transaction()` + `Schedule::where('id', $id)->lockForUpdate()->first()` sebelum insert ke `booking_seats`.
> - Saat booking dibuat, sistem memeriksa apakah `seat_number` pada `schedule_id` tersebut sudah ada di booking dengan status `paid`, `checked_in`, atau (`pending_payment` AND `locked_until > now()`).
> - Jika kursi `expired` (lewat 15 menit tidak dibayar), job/scheduler otomatis melepas kursi tersebut.

### 7. `payments`
Riwayat transaksi pembayaran (Midtrans / Xendit / Simulasi Sandbox).
- `id`, `booking_id` (FK), `gateway_reference`, `payment_method` (`qris`, `va_bca`, `va_mandiri`, `va_bri`), `amount`, `status` (`pending`, `settlement`, `expire`, `failed`), `paid_at`, `raw_payload` (JSON).
