# Product Requirements Document (PRD) — CBU Travel

**Versi:** 2.0 (Diselaraskan dengan Arsitektur Laravel + PostgreSQL)  
**Nama Produk:** CBU Travel (Aplikasi Pemesanan Tiket Bus Cahaya Bakti Utama / MGI-CBU)  
**Referensi UI/UX:** DAMRI Apps (lihat [04_REFERENSI_DESAIN_UI.md](04_REFERENSI_DESAIN_UI.md))  
**Platform:** Flutter Android (Penumpang & Petugas) | **Backend:** Laravel 12 REST API + PostgreSQL  
**Pembayaran:** Simulasi Sandbox (untuk demonstrasi/tugas kuliah)

---

## 1. Latar Belakang & Tujuan Produk
**Cahaya Bakti Utama (CBU / MGI-CBU)** melayani transportasi bus antarkota (AKAP & AKDP) di koridor Jawa Barat – Jabodetabek. Aplikasi **CBU Travel** dibangun untuk mempermudah calon penumpang mencari rute, melihat jadwal dan tarif, memilih kursi secara *real-time*, melakukan pembayaran simulasi, serta mendapatkan **E-Tiket QR Code** yang dapat divalidasi petugas saat keberangkatan.

### Sistem yang Dikembangkan
1. **CBU Passenger App (Flutter Android):** Pencarian rute, pilih jadwal, pilih kursi (anti *double-booking*), checkout, pembayaran simulasi, E-Tiket QR offline, dan riwayat perjalanan.
2. **CBU Crew / Check-in (Flutter Android — Role `crew`):** Pemindaian QR Code / input kode booking untuk validasi tiket sebelum keberangkatan.
3. **Backend API & Admin (Laravel 12 + PostgreSQL):** REST API `/api/v1`, *seat locking* 15 menit (`DB::transaction` + `lockForUpdate`), pengelolaan rute, jadwal, armada, transaksi, dan laporan.

---

## 2. Pengguna & Hak Akses
| Role | Hak Akses |
| :--- | :--- |
| **Guest** | Melihat kota, rute, jadwal, dan ketersediaan kursi tanpa login; wajib login saat checkout. |
| **Customer (`passenger`)** | Cari jadwal, pilih kursi, booking, pembayaran simulasi, lihat E-Tiket QR & riwayat. |
| **Petugas (`crew`)** | Melihat jadwal hari ini, scan QR Code / validasi kode booking untuk check-in. |
| **Admin (`admin`)** | Mengelola armada, rute, titik naik/turun, jadwal, transaksi, dan laporan. |

---

## 3. Daftar 15 Rute Utama (Publikasi MGI-CBU)
1. Bandung – Bogor
2. Bandung – Cileungsi
3. Bandung – Depok
4. Bandung – Cibinong
5. Bandung – Leuwiliang
6. Bandung – Sukabumi
7. Garut – Bogor
8. Pelabuhan Ratu – Bogor
9. Pelabuhan Ratu – Sukabumi
10. Sumber – Cikarang (CBU)
11. Sumedang – Bekasi
12. Sumedang – Cikarang
13. Sumedang – Kampung Rambutan
14. Wado – Bekasi
15. Wado – Kampung Rambutan

*(Catatan: Data jadwal dan tarif awal menggunakan data publikasi `mgi-cbu.com` sebagai data simulasi.)*

---

## 4. Prioritas Fitur
- **P0 (Wajib):** Autentikasi (Sanctum), pencarian rute & tanggal, daftar jadwal, detail armada & fasilitas, pilih kursi (maks 4 kursi + kunci 15 menit), checkout, pembayaran simulasi, E-Tiket QR Code, dan check-in petugas.
- **P1 (Penting):** Riwayat transaksi, filter/strip kalender horizontal, penandaan kursi khusus Wanita, dan dashboard/endpoint admin.
- **P2 (Lanjutan):** Notifikasi push, refund/reschedule mandiri, loyalty point, dan GPS bus *real-time*.

---

## 5. Pembagian Tugas Tim (5 Anggota)
| Anggota | Fokus Tanggung Jawab |
| :--- | :--- |
| **Anggota 1** | Project leader, setup Laravel + PostgreSQL, autentikasi Sanctum, integrasi project. |
| **Anggota 2** | Beranda, pencarian rute, daftar jadwal (strip kalender), dan aset duotone SVG. |
| **Anggota 3** | Detail armada, denah kursi interaktif (*top-down* SVG), dan endpoint/alur booking (*seat lock*). |
| **Anggota 4** | Pembayaran simulasi, E-Tiket QR Code (cache offline), dan riwayat pesanan. |
| **Anggota 5** | Mode Petugas (Scan QR check-in), modul Admin, seeder 15 rute MGI-CBU, dan testing. |

---

## 6. Dokumen Teknis Terkait
- Alur Pengguna: [01_ALUR_PENGGUNA.md](01_ALUR_PENGGUNA.md)
- Skema Database PostgreSQL: [02_ARSITEKTUR_DATABASE.md](02_ARSITEKTUR_DATABASE.md)
- Struktur Folder & Kontrak API: [03_STRUKTUR_FOLDER_DAN_API.md](03_STRUKTUR_FOLDER_DAN_API.md)
- Referensi Desain UI & Aset Visual: [04_REFERENSI_DESAIN_UI.md](04_REFERENSI_DESAIN_UI.md)
