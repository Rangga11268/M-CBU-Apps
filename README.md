# Aplikasi Pemesanan Tiket Bus AKAP Online

Project aplikasi mobile pemesanan tiket bus **AKAP (Antar Kota Antar Provinsi)** berbasis **Flutter** + **Laravel REST API** + **PostgreSQL**, dirancang ringkas, anti *double-booking*, dan siap demo untuk penilaian akademik maupun operasional PO nyata.

---

## Saran Nama PT / PO Bus

Karena belum menentukan nama PT/PO, berikut 3 opsi yang realistis untuk karakter bus AKAP Indonesia:

| Opsi | Nama PO / PT | Kode Lambung | Karakter Brand & Warna Aksen |
| :--- | :--- | :--- | :--- |
| **1 (Rekomendasi)** | **PO Tunggal Jaya Transport** (`PT Tunggal Jaya Transindo`) | `TJ-01`, `TJ-02` | Elegan, terpercaya, akrab dengan rute Pantura / Jawa. Warna: **Deep Navy + Emas/Amber** atau **Cobalt Blue**. |
| **2** | **PO Nusantara Ekspres** (`PT Nusantara Lintas Ekspres`) | `NE-01`, `NE-02` | Modern & nasionalis (cocok untuk rute lintas Jawa–Sumatera). Warna: **Emerald Slate + Cobalt**. |
| **3** | **PO Pratama Trans** (`PT Pratama Armada Sejahtera`) | `PT-01`, `PT-02` | Korporat bersih ala Big Bird / Suites Class. Warna: **Obsidian + Azure Blue**. |

---

## Daftar Dokumen Arsitektur

0. [00_PRD_CBU_TRAVEL.md](docs/00_PRD_CBU_TRAVEL.md) — PRD CBU Travel v2.0 (15 rute MGI-CBU, Laravel + PostgreSQL, & pembagian tugas 5 anggota).
1. [01_ALUR_PENGGUNA.md](docs/01_ALUR_PENGGUNA.md) — Alur 4 langkah penumpang, alur scan QR kondektur, & detail penting di lapangan.
2. [02_ARSITEKTUR_DATABASE.md](docs/02_ARSITEKTUR_DATABASE.md) — ERD 7 tabel inti PostgreSQL, aturan *Seat Locking* 15 menit, & anti *double-booking*.
3. [03_STRUKTUR_FOLDER_DAN_API.md](docs/03_STRUKTUR_FOLDER_DAN_API.md) — Struktur direktori `backend/` & `mobile/` + kontrak REST API v1.
4. [04_REFERENSI_DESAIN_UI.md](docs/04_REFERENSI_DESAIN_UI.md) — Referensi desain UI/UX & aset visual gaya DAMRI Apps (palet warna, custom duotone SVG, & pola layar).
5. [05_DATA_JADWAL_MGI_CBU.md](docs/05_DATA_JADWAL_MGI_CBU.md) — Data lengkap jadwal, tarif, kelas, & titik lintasan dari 15 poster MGI-CBU.
