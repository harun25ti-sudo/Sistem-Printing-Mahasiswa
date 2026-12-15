# Lembar — Sistem Printing Mahasiswa

Aplikasi web **Laravel** untuk layanan cetak dokumen mahasiswa yang menghubungkan **Pelanggan (Mahasiswa)**, **Mitra Printing**, **Kurir Pengantar**, dan **Administrator** dalam satu alur transaksi.

<img width="1360" height="683" alt="image" src="https://github.com/user-attachments/assets/e397b41e-7a79-4af8-a24b-14c1d6252551" />

---

## 1. Alur Sistem

1. **Pendaftaran & Autentikasi**
   - Pengguna mendaftar melalui `/register` dengan memilih role (`pelanggan`, `mitra`, `kurir`, atau `admin`).
   - Akun `pelanggan` langsung aktif (`approved`), sedangkan `mitra`, `kurir`, dan `admin` berstatus `pending` hingga disetujui oleh Admin.
   - Setelah login, `/dashboard` otomatis mengarahkan pengguna ke dashboard masing-masing role.

2. **Alur Pemesanan & Pengantaran**
   - **Pelanggan** memilih mitra di *Cari Mitra*, mengunggah dokumen (`PDF/DOC/DOCX`), menentukan spesifikasi cetak, lalu membuat pesanan (`status: menunggu_bayar`).
   - **Pelanggan** mengunggah bukti pembayaran (`QRIS` / transfer) pada pesanan tersebut (`payment_status: pending`).
   - **Admin** memverifikasi pembayaran di `/lembar/admin/payments`. Jika valid, `payment_status` menjadi `verified` dan `status` pesanan berubah menjadi `menunggu_mitra`.
   - **Mitra** menerima pesanan di *Pesanan Masuk* (`status: sedang_dicetak`), memproses cetak di *Antrean Cetak*, lalu menandainya `siap_diantar`.
   - **Kurir** mengambil pesanan `siap_diantar` dari *Dashboard Kurir* (tombol **Ambil Pesanan**), mengantar ke pelanggan, lalu mengunggah foto bukti pengiriman bersama wajah pelanggan untuk menyelesaikan tugas (`status: selesai`).
   - **Pelanggan** menekan tombol **Terima Pesanan** di *Pesanan Saya* untuk mengonfirmasi penerimaan (`buyer_confirmed_at`).

3. **Alur Komplain & Pesan (Pusat Bantuan)**
   - Role non-admin (`pelanggan`, `mitra`, `kurir`) dapat mengajukan komplain terkait pesanannya sendiri melalui menu **Komplain** (otomatis ditujukan ke Admin, dengan lampiran hingga 10 MB).
   - Semua komplain, balasan Admin, serta pengumuman **Pusat Bantuan** (broadcast ke seluruh akun) terpusat di menu **Pesan** (`/lembar/messages`) dengan tampilan thread mirip email dan terhubung ke ikon lonceng notifikasi di header.
   - **Admin** dapat melihat struk lengkap pesanan beserta foto bukti pengiriman kurir di `/lembar/admin/orders/{id}` dan langsung menghubungi Pelanggan, Mitra, atau Kurir dari halaman tersebut.

---

## 2. Teknologi & Struktur Utama

- **Framework:** Laravel (PHP) + Blade Templates
- **Antarmuka:** DropX Admin (Tailwind CSS + Lucide Icons)
- **Database:** MySQL (`sistem_printing_mahasiswa`)
- **Keamanan & Akses:** Middleware `checkislogin` (wajib login) dan `checkrole:<role>` (pembatasan hak akses per role, mengembalikan `403` jika tidak sesuai)
- **File Storage:** `storage/app/public/` (dokumen cetak, bukti bayar, bukti pengiriman kurir, lampiran pesan)

---

## 3. Fitur per Role

### Pelanggan (`/lembar/buyer/*`)
- **Beranda (`/lembar/buyer/home`):** ringkasan total pesanan, pesanan berjalan, pesanan terbaru, alamat utama, dan rekomendasi mitra.
- **Cari Mitra (`/lembar/buyer/marketplace`):** daftar mitra aktif dengan filter (*Sekitar kampus*, *Cetak warna*, *Bisa antar*) dan pengurutan harga/nama.
- **Pesanan Saya (`/lembar/buyer/orders`):** buat pesanan baru (upload dokumen + hitung total otomatis), upload bukti pembayaran, dan konfirmasi **Terima Pesanan**.
- **Alamat Saya (`/lembar/buyer/addresses`):** tambah alamat pengiriman, atur alamat utama, dan hapus alamat.
- **Profil Akun (`/lembar/buyer/profile`):** ubah nama, email, dan nomor telepon.

### Mitra Printing (`/lembar/partner/*`)
- **Ringkasan (`/lembar/partner/dashboard`):** status toko, statistik pesanan masuk/antrean/selesai, dan total pendapatan terverifikasi.
- **Pesanan Masuk (`/lembar/partner/incoming`):** terima (`sedang_dicetak`) atau tolak (`dibatalkan`) pesanan yang sudah diverifikasi Admin.
- **Antrean Cetak (`/lembar/partner/queue`):** daftar pesanan yang sedang dicetak dan tombol **Siap Diantar**.
- **Layanan & Harga (`/lembar/partner/services`):** atur nama toko, lokasi, alamat, deskripsi, tarif BW/warna, dan fasilitas.
- **Jadwal & Kapasitas (`/lembar/partner/schedule`):** atur status operasional (`aktif`/`nonaktif`) dan batas maksimal antrean.
- **Pendapatan (`/lembar/partner/revenue`):** rekap transaksi terverifikasi.

### Kurir (`/lembar/courier/*`)
- **Dashboard (`/lembar/courier/dashboard`):** daftar pesanan `siap_diantar` yang belum diambil dengan tombol **Ambil Pesanan**.
- **Tugas Antar (`/lembar/courier/tasks`):** daftar pesanan yang sedang diantar oleh kurir terkait, wajib upload foto bukti pengiriman sebelum menekan **Selesai Diantar**.
- **Riwayat Antar (`/lembar/courier/history`):** daftar pengantaran yang telah diselesaikan.

### Administrator (`/dashboard`, `/lembar/admin/*`, & CRUD)
- **Dashboard Admin (`/dashboard`):** statistik pendapatan, pelanggan, pesanan, dan grafik mingguan.
- **Verifikasi Akun (`/admin/verification`):** menyetujui atau menolak pendaftaran `mitra`, `kurir`, dan `admin`.
- **Semua Pesanan (`/lembar/admin/orders` & `/lembar/admin/orders/{id}`):** pemantauan seluruh pesanan (dengan filter status & rentang waktu `datetime-local`) dan halaman struk/detail lengkap (detail pelanggan, mitra, kurir, bukti bayar, bukti pengiriman kurir, serta tombol hubungi langsung).
- **Verifikasi Pembayaran (`/lembar/admin/payments`):** verifikasi atau tolak bukti pembayaran pelanggan.
- **Komplain (`/lembar/admin/complaints`):** tindak lanjut komplain (cetak ulang / selesai).
- **Manajemen Data:** CRUD `pelanggan`, `user`, `mitra`, dan `kurir`.

---

## 4. Daftar Routing Utama

| Prefix / URL | Nama Route | Role | Keterangan |
|---|---|---|---|
| `/` | `home` | Publik | Halaman utama |
| `/login`, `/register`, `POST /logout` | `login`, `register`, `logout` | Publik / Auth | Autentikasi pengguna |
| `GET /dashboard` | `dashboard` | Semua (Login) | Dispatcher ke dashboard sesuai role |
| `/lembar/buyer/home` | `lembar.buyer.home` | `pelanggan` | Beranda pembeli |
| `/lembar/buyer/marketplace` | `lembar.buyer.marketplace` | `pelanggan` | Daftar & filter mitra |
| `/lembar/buyer/orders` | `lembar.buyer.orders` | `pelanggan` | Daftar & buat pesanan |
| `POST /lembar/buyer/orders` | `lembar.buyer.orders.store` | `pelanggan` | Simpan pesanan baru |
| `POST /lembar/buyer/orders/{id}/payment` | `lembar.buyer.orders.payment` | `pelanggan` | Upload bukti pembayaran |
| `PATCH /lembar/buyer/orders/{id}/confirm` | `lembar.buyer.orders.confirm` | `pelanggan` | Konfirmasi terima pesanan |
| `/lembar/buyer/addresses` | `lembar.buyer.addresses` | `pelanggan` | Kelola alamat (`store`, `primary`, `destroy`) |
| `/lembar/buyer/profile` | `lembar.buyer.profile` | `pelanggan` | Lihat & update profil |
| `/lembar/partner/dashboard` | `lembar.partner.dashboard` | `mitra` | Ringkasan toko |
| `/lembar/partner/incoming` | `lembar.partner.incoming` | `mitra` | Pesanan masuk (`accept`, `reject`) |
| `/lembar/partner/queue` | `lembar.partner.queue` | `mitra` | Antrean cetak (`ready`) |
| `/lembar/partner/services` | `lembar.partner.services` | `mitra` | Atur layanan & harga |
| `/lembar/partner/schedule` | `lembar.partner.schedule` | `mitra` | Atur jadwal & kapasitas |
| `/lembar/partner/revenue` | `lembar.partner.revenue` | `mitra` | Rekap pendapatan |
| `/lembar/courier/dashboard` | `lembar.courier.dashboard` | `kurir` | Dashboard & ambil pesanan (`claim`) |
| `/lembar/courier/tasks` | `lembar.courier.tasks` | `kurir` | Tugas antar & upload bukti (`complete`) |
| `/lembar/courier/history` | `lembar.courier.history` | `kurir` | Riwayat pengantaran |
| `/lembar/messages`, `/lembar/messages/{id}` | `lembar.messages.*` | Semua (Login) | Kotak masuk, thread chat, & Pusat Bantuan |
| `/lembar/complaints` | `lembar.complaints.index` | Semua (Login) | Form komplain ke Admin |
| `/lembar/admin/orders`, `/lembar/admin/orders/{id}` | `lembar.admin.orders`, `.show` | `admin` | Daftar & struk detail pesanan |
| `/lembar/admin/payments` | `lembar.admin.payments` | `admin` | Verifikasi & tolak pembayaran |
| `/lembar/admin/complaints` | `lembar.admin.complaints` | `admin` | Daftar & aksi komplain |
| `/admin/verification`, `/pelanggan`, `/user`, `/mitra`, `/kurir` | Resource / Verifikasi | `admin` | Manajemen akun & master data |

---

## 5. Instalasi & Pengujian

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

Menjalankan pengujian fitur utama:

```bash
php artisan test tests/Feature/BuyerFeatureTest.php tests/Feature/PartnerFeatureTest.php tests/Feature/CourierFeatureTest.php tests/Feature/MessageFeatureTest.php
```
