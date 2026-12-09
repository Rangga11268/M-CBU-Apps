# Struktur Folder & Kontrak REST API

## 1. Struktur Direktori Project

```text
akap-bus-ticketing/
├── README.md
├── docs/
│   ├── 01_ALUR_PENGGUNA.md
│   ├── 02_ARSITEKTUR_DATABASE.md
│   └── 03_STRUKTUR_FOLDER_DAN_API.md
├── backend/                        # Laravel 12 REST API + PostgreSQL
│   ├── app/
│   │   ├── Http/Controllers/Api/V1/
│   │   │   ├── AuthController.php
│   │   │   ├── ScheduleController.php
│   │   │   ├── BookingController.php
│   │   │   ├── PaymentWebhookController.php
│   │   │   └── CrewCheckInController.php
│   │   ├── Models/
│   │   │   ├── Bus.php
│   │   │   ├── Route.php
│   │   │   ├── RouteStop.php
│   │   │   ├── Schedule.php
│   │   │   ├── Booking.php
│   │   │   ├── BookingSeat.php
│   │   │   └── Payment.php
│   │   └── Console/Commands/
│   │       └── ReleaseExpiredBookings.php
│   └── database/migrations/
└── mobile/                         # Flutter (Riverpod + GoRouter + Dio)
    └── lib/
        ├── core/
        │   ├── network/api_client.dart
        │   ├── theme/app_colors.dart
        │   └── utils/formatters.dart
        └── features/
            ├── auth/               # Login & Register
            ├── search/             # Beranda Cari Rute & Daftar Jadwal
            ├── seat_selection/     # Denah Kursi & Pilih Titik Agen
            ├── checkout/           # Data Penumpang & Pembayaran
            ├── tickets/            # Tiket Saya & E-Tiket QR Offline
            └── crew_scanner/       # Mode Kondektur Scan QR Check-in
```

---

## 2. Daftar Endpoint REST API (`/api/v1`)

### Publik (Tanpa Login)
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/cities` | Daftar kota asal & tujuan yang tersedia |
| `GET` | `/schedules?origin=...&destination=...&date=YYYY-MM-DD&seats=1` | Cari jadwal bus + sisa kursi tersedia |
| `GET` | `/schedules/{id}/seats` | Ambil `seat_layout` bus, daftar kursi terisi/terkunci, serta daftar titik naik & turun (`route_stops`) |

### Autentikasi
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `POST` | `/auth/register` | Daftar akun penumpang baru |
| `POST` | `/auth/login` | Login email/password ➔ Sanctum Bearer Token |
| `POST` | `/auth/logout` | Revoke token aktif |

### Pemesanan & E-Tiket (Perlu Login `auth:sanctum`)
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `POST` | `/bookings` | Kunci kursi 15 menit (`DB::transaction` + `lockForUpdate`) & buat tagihan pembayaran |
| `GET` | `/bookings` | Daftar tiket saya (Aktif & Riwayat) |
| `GET` | `/bookings/{booking_code}` | Detail E-Tiket + `qr_token` + koordinat agen |
| `POST` | `/bookings/{booking_code}/simulate-pay` | Simulasi pelunasan instan (untuk demo/sandbox) |

### Kondektur / Agen (`role:crew,admin`)
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/crew/schedules/today` | Daftar keberangkatan bus hari ini |
| `POST` | `/crew/check-in` | Validasi `qr_token` / `booking_code` ➔ ubah status ke `checked_in` |
