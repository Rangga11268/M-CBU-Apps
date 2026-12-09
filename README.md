# M-CBU Apps — Aplikasi Pemesanan Tiket Bus AKAP & AKDP

Aplikasi pemesanan tiket bus **AKAP & AKDP** resmi untuk layanan **PT Maya Gapura Intan (MGI)** dan **Cahaya Bakti Utama (CBU)**, berbasis **Flutter** (`mobile/`) + **Laravel 13 REST API & Tabler Admin Panel** (`backend/`) + **PostgreSQL/SQLite**.

---

## Identitas Brand & Palet Warna

| Komponen | Nilai |
| :--- | :--- |
| **Nama Aplikasi** | **M-CBU Apps** |
| **Operator** | **PT Maya Gapura Intan (MGI)** & **Cahaya Bakti Utama (CBU)** |
| **Warna Primer** | Hijau Botol (`#0B4F36`) |
| **Warna Aksen** | Biru Royal MGI (`#1D4ED8`) |
| **Kode Lambung Demo** | `MGI-01`, `CBU-01`, `CBU-02` |

---

## Cara Menjalankan Singkat

1. **Backend & Admin Panel (`backend/`):**
   ```bash
   cd backend
   php artisan migrate --seed
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   - Admin Panel: `http://127.0.0.1:8000/admin/login` (`admin@cbu.test` / `password`)
   - Akun Demo Mobile: `passenger@cbu.test` / `password` | Petugas: `crew@cbu.test` / `password`
   - **Alternatif Database (MySQL / Laragon / XAMPP):** Ubah `DB_CONNECTION=mysql`, `DB_PORT=3306`, `DB_DATABASE=akap_bus_ticketing`, `DB_USERNAME=root`, lalu jalankan `php artisan migrate --seed`.

2. **Mobile App (`mobile/`):**
   ```bash
   cd mobile
   flutter pub get
   flutter run
   ```

---

## Daftar Dokumen Arsitektur

0. [00_PRD_CBU_TRAVEL.md](docs/00_PRD_CBU_TRAVEL.md) — PRD M-CBU Apps (15 rute MGI-CBU, Laravel + PostgreSQL, & pembagian tugas 5 anggota).
1. [01_ALUR_PENGGUNA.md](docs/01_ALUR_PENGGUNA.md) — Alur 4 langkah penumpang, alur scan QR kondektur, & detail penting di lapangan.
2. [02_ARSITEKTUR_DATABASE.md](docs/02_ARSITEKTUR_DATABASE.md) — ERD tabel inti PostgreSQL, aturan *Seat Locking* 15 menit, & anti *double-booking*.
3. [03_STRUKTUR_FOLDER_DAN_API.md](docs/03_STRUKTUR_FOLDER_DAN_API.md) — Struktur direktori `backend/` & `mobile/` + kontrak REST API v1.
4. [04_REFERENSI_DESAIN_UI.md](docs/04_REFERENSI_DESAIN_UI.md) — Referensi desain UI/UX & aset visual.
5. [05_DATA_JADWAL_MGI_CBU.md](docs/05_DATA_JADWAL_MGI_CBU.md) — Data lengkap jadwal, tarif, kelas, & titik lintasan dari 15 poster MGI-CBU.
