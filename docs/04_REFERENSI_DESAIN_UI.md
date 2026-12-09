# Referensi Desain UI & Aset Visual (Gaya DAMRI Apps)

Dokumen ini menjadi acuan desain antarmuka (*UI/UX*) dan standar aset visual untuk aplikasi mobile **MGI-CBU / AKAP**, mengadopsi pola visual **DAMRI Apps** yang bersih, resmi, dan mudah digunakan.

---

## 1. Palet Warna & Token (`app_colors.dart`)

| Token | Hex | Penggunaan |
| :--- | :--- | :--- |
| `primary` | `#0D3B8E` | Header melengkung Beranda, App Bar, pill/toggle aktif, ikon fasilitas |
| `accent` | `#F6B922` | Tombol CTA utama (*Cari Tiket*, *Beli Tiket*, *Selanjutnya*), kursi *Dipilih*, ikon tukar rute (`⇅`) |
| `background` | `#F8FAFC` | Latar belakang utama halaman (*light-mode*) |
| `surface` | `#FFFFFF` | Kartu mengambang (*elevated card*) dengan sudut membulat `12–16px` |
| `border` | `#E2E8F0` | Garis tepi tipis kartu dan chip fasilitas |
| `seatOccupied` | `#CBD5E1` | Kursi *Terisi* (abu-abu kebiruan) |
| `seatFemale` | `#F48FB1` | Kursi khusus *Wanita* (pink pastel) |
| `danger` | `#DC2626` | Badge diskon, countdown promo mendesak, peringatan validasi |

---

## 2. Standar Aset Visual (Bukan Sekadar Ikon Polos)

Agar tampilan tidak terasa generik, aset dibagi menjadi 4 kategori:

1. **Custom Duotone SVG (2 Warna: Navy `#0D3B8E` + Emas `#F6B922`)**
   - Dipakai pada **5 menu layanan Beranda**: *Pembatalan*, *Info Armada*, *Loket*, *Info Trayek*, dan *Voucher*.
   - Di Flutter dirender menggunakan `flutter_svg` agar tetap tajam di semua resolusi.
2. **Custom SVG Kursi *Top-Down* (Halaman Pilih Kursi)**
   - **Bukan** kotak persegi polos: setiap kursi digambar tampak atas lengkap dengan lekukan sandaran dan sepasang *armrest* kiri-kanan, dengan nomor kursi di tengah.
   - Mendukung **4 state warna**: *Kosong* (putih border abu), *Terisi* (`#CBD5E1`), *Wanita* (`#F48FB1`), dan *Dipilih* (`#F6B922`).
   - Dilengkapi ikon vektor solid untuk orientasi **Tangga / Pintu / Supir**.
3. **Outline Monochrome Icons (Material / Lucide)**
   - Dipakai pada **grid fasilitas 2 kolom** di halaman Detail Armada (*AC, Toilet, Reclining Seat, Music, Video, Power Outlet, Smoking Area*) di dalam chip putih berborder tipis.
4. **Foto Asli & Banner Komposit**
   - **Galeri Foto Bus Asli** pada halaman Detail Armada (eksterior & interior).
   - **Banner Promo / Info Bagasi** bergaya kartu membulat di Beranda.

---

## 3. Pola Layar Utama yang Diadopsi

- **Beranda:** Header biru navy (logo, sapaan, tombol CS WhatsApp), kartu pencarian cepat, *Pencarian Terakhir* dengan tag kategori (`AKAP`, `Bandara`, `Dalam Kota`), menu 5 ikon duotone, dan banner info bagasi.
- **Pencarian Rute:** Kartu Asal–Tujuan dengan tombol tukar (`⇅`), toggle **Pulang-Pergi**, pemilih tanggal, dan **Quick Pill Penumpang (`1`, `2`, `3`, `4`)** tanpa dropdown.
- **Daftar Jadwal:** **Strip kalender horizontal 6–7 hari** di bagian atas untuk pindah tanggal cepat, kartu jadwal dengan *timeline* jam berangkat–tiba, alamat detail titik keberangkatan, harga, dan tombol CTA *Beli Tiket*.
- **Detail Armada:** Carousel foto bus, sisa kursi, durasi perjalanan, kotak alamat titik berangkat + ikon peta, serta grid fasilitas.
- **Pilih Kursi:** Denah interaktif 4 status (termasuk kursi *Wanita*) + tombol sticky *Selanjutnya*.
