# Alur Pengguna & Detail Operasional (AKAP)

Aplikasi hanya memiliki **2 peran utama** agar fokus dan tidak over-engineered:
1. **Penumpang** (Cari jadwal, pilih kursi, bayar, E-Tiket QR).
2. **Kondektur / Agen** (Scan QR E-Tiket saat penumpang naik bus).

---

## A. Alur Penumpang (4 Langkah Bersih)

```mermaid
flowchart LR
    A["1. Beranda: Cari Rute & Tanggal"] --> B["2. Daftar Jadwal & Kelas Bus"]
    B --> C["3. Denah Kursi & Titik Naik/Turun"]
    C --> D["4. Checkout 1-Halaman & Bayar"]
    D --> E["E-Tiket QR Code (Siap Scan)"]
```

### Langkah 1 — Beranda (Cari Tiket)
- **4 Input Utama:**
  1. Kota / Terminal Asal (dengan tombol tukar `⇄`).
  2. Kota / Terminal Tujuan.
  3. Tanggal Berangkat (shortcut cepat: `Hari Ini`, `Besok`).
  4. Jumlah Kursi (`1` s/d maks `4` kursi per transaksi untuk mencegah borong/calo).
- **Guest Browse:** Pengguna bisa mencari jadwal dan melihat ketersediaan kursi **tanpa wajib login di awal**. Login/isi data baru diminta saat masuk Langkah 4.

### Langkah 2 — Pilih Jadwal & Kelas Bus
Setiap kartu jadwal menampilkan informasi inti saja:
- Jam Berangkat ➔ Estimasi Tiba + Durasi perjalanan.
- Nama Bus / Kode Lambung + Kelas (*Executive 2-2*, *Suites / Sleeper*, *Double Decker*).
- Sisa kursi tersedia (mis. `Tersisa 6 kursi`).
- Harga per kursi.
- Ikon fasilitas ringkas (`AC`, `Toilet`, `Makan`, `Legrest`) — tanpa kode teknis sasis/mesin.

### Langkah 3 — Denah Kursi & Titik Naik/Turun (Agen)
- **Denah Kursi Interaktif:**
  - Menampilkan posisi **Supir, Pintu Depan/Tengah, Toilet, dan Area Merokok**.
  - Untuk armada *Double Decker / Suites*, sediakan switch **Dek Bawah** & **Dek Atas**.
  - Maksimal 3 status visual: `Tersedia` (Putih/Abu), `Terisi` (Gelap/Terkunci), `Dipilih` (Biru Aksen).
- **Titik Naik (*Boarding Point*) & Turun (*Drop-off Point*):**
  - Penumpang memilih agen/terminal spesifik (mis. *Agen Pondok Pinang - 18:30* ➔ *Terminal Tirtonadi - 04:00*), bukan sekadar nama kota.

### Langkah 4 — Checkout 1-Halaman & Pembayaran
- Isi **Nama Lengkap** & **Nomor WhatsApp** per penumpang (dengan toggle *"Samakan dengan pemesan"* jika >1 kursi).
- Saat klik **Lanjut Bayar**, sistem mengunci kursi selama **15 menit** (*countdown timer* tampil jelas).
- Pilih metode pembayaran (QRIS / Virtual Account).
- Setelah lunas, otomatis terbit **E-Tiket QR Code** yang tersimpan di cache lokal HP agar tetap bisa dibuka meski sinyal di terminal lemah.

---

## B. Alur Kondektur / Agen (1 Layar Fokus)

1. Login dengan akun role `crew` / `agent`.
2. Pilih jadwal keberangkatan hari ini.
3. Tekan tombol **Scan QR Tiket** (atau input manual kode booking `TJ-XXXXXX`).
4. Sistem memvalidasi tiket:
   - Status `paid` & jadwal cocok ➔ otomatis ubah ke `checked_in` + munculkan nama penumpang & nomor kursi.
   - Tiket sudah pernah dipakai (`checked_in`) atau salah jadwal ➔ tampilkan peringatan merah agar tidak ada tiket ganda.

---

## C. Hal-Hal Kecil yang Wajib Diperhatikan
- **Konfirmasi Tanggal & Rute Besar:** Sebelum bayar, tampilkan ringkasan rute + tanggal dengan jelas agar penumpang tidak salah beli tanggal *hari ini* vs *besok*.
- **Tombol Google Maps di E-Tiket:** Arahkan ke koordinat titik Agen keberangkatan agar penumpang tidak nyasar.
- **Kontak Agen / CS WhatsApp:** 1 tombol bantuan di E-Tiket yang otomatis menyertakan Kode Booking.
