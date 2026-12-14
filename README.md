# Sistem Printing Mahasiswa (Lembar)

> Dokumen handoff untuk AI/developer lain. Berisi peta folder, role, halaman, dan fitur.
> **Update terakhir:** 14 Desember 2026
> **Branch aktif:** `harun-pelanggan-dan-mitra`
> **Commit terakhir:** `Login` (`ddddc2e`), sebelumnya `P12_Seeder_Pagination_Filter_Search` (`6bd8269`)

---

## 1. Ringkasan Proyek

Aplikasi web **Laravel** untuk layanan cetak dokumen mahasiswa (brand UI: **Lembar**). Ada dua lapisan tampilan:

1. **Panel Admin (Blade + template DropX/Volt)**: dashboard, CRUD pelanggan/user/mitra/kurir, dan verifikasi akun. Ini bagian yang **terhubung ke database dan controller** (fungsional).
2. **Lembar (prefix `/lembar`)**: antarmuka per role (Pembeli, Mitra Printing, Kurir, Administrator). Sebagian besar masih **UI/preview statis** (controller hanya me-render view, tanpa query data).

Autentikasi memakai tabel `users` dengan kolom `role` (`pelanggan`, `mitra`, `kurir`, `admin`) dan `status` (`pending`, `approved`, `rejected`).

---

## 2. Peta Folder (yang penting)

| Folder / File | Isi | Catatan untuk editor |
|---|---|---|
| `routes/web.php` | Semua route aplikasi | Sumber kebenaran untuk URL & controller |
| `app/Http/Controllers/` | Controller | `LembarController` (UI Lembar), `AuthController` (login/register), `DashboardController`, `PelangganController`, `UserController`, `MitraController`, `KurirController`, `VerificationController`, `QuestionController`, `HomeController` |
| `app/Http/Middleware/` | Middleware | `CheckIsLogin` (wajib login), `CheckRole` (cek role), `EnsureUserRole` |
| `app/Models/` | Model Eloquent | `User`, `Pelanggan`, `Mitra`, `Kurir`, `Biodata1083`, `Post1083`, `Story1083` |
| `database/migrations/` | Skema tabel | Migrasi role & status user ada di `2026_11_18_000001` dan `2026_11_19_000001` |
| `database/seeders/` | Data awal | `DatabaseSeeder.php`, `CreatePelangganDummy.php` |
| `database/database.sqlite` | Database lokal (SQLite) | Jangan dihapus saat testing |
| `resources/views/auth/` | Halaman login & register | |
| `resources/views/admin/` | Halaman panel admin | Subfolder: `pelanggan`, `user`, `mitra`, `kurir`, `verification`, `orders`, `payments`, `complaints` |
| `resources/views/lembar/` | UI Lembar per role | Subfolder: `buyer`, `partner`, `courier`, `admin`, plus `index.blade.php` (workbench preview semua role) |
| `resources/views/components/lembar/` | Komponen UI Lembar | `sidebar.blade.php`, `topbar.blade.php`, `modals.blade.php`. Menu sidebar diisi lewat JavaScript |
| `resources/views/layouts/` | Layout induk | `buyer.blade.php`, `workspace.blade.php`, `admin/` (layout panel admin), `auth/` |
| `resources/views/` (root) | Halaman publik | `home.blade.php`, `welcome.blade.php`, `halaman-mahasiswa*.blade.php`, `halaman-about.blade.php`, `home-question-respon.blade.php` |
| `public/` | Entry point web | `index.php`, `assets/`, `assets-admin/`, `storage/` |
| `dropx-admin-v1.0.0/` | Template admin mentah (sumber) | Jangan diedit untuk fitur app. Ambil komponen seperlunya |
| `volt-template/` | Template UI mentah (sumber) | Sama seperti di atas, sebagai referensi tampilan |
| `Montserrat (font)/` | File font | Aset tipografi |
| `NotionBPF/` | Materi kuliah (markdown) | **Bukan bagian aplikasi**, bisa diabaikan saat coding |
| `storage/`, `bootstrap/`, `config/`, `tests/` | Standar Laravel | |
| `vendor/`, `.git/`, `node_modules/` | Dependensi & git | **Jangan diedit** |
| `sidebarMenu.php` | File di root | Belum diperiksa isinya, cek sebelum diubah |

Catatan: di `app/Http/Controllers/` ada `MahasiswaController`, `MatakuliahController`, dan `PegawaiController` yang **tidak dipakai** di `routes/web.php`. Kemungkinan sisa dari versi lama.

---
## 3. Role & Akses

| Role (UI) | Nilai di DB | Status saat daftar | Akses utama |
|---|---|---|---|
| Pelanggan / Pembeli | `pelanggan` | `approved` (langsung aktif) | `/lembar/buyer/*` |
| Mitra Printing | `mitra` | `pending` (tunggu verifikasi admin) | `/lembar/partner/*` |
| Kurir Pengantar | `kurir` | `pending` (tunggu verifikasi admin) | `/lembar/courier/*` |
| Administrator | `admin` | `pending` (tunggu verifikasi admin) | `/admin/*`, route CRUD (`pelanggan`, `user`, `mitra`, `kurir`), `/lembar/admin/*` |

Aturan akses yang berlaku sekarang:

- Login ditolak jika `status = pending` (akun menunggu verifikasi) atau `status = rejected`.
- Route `/login` selalu menampilkan form login untuk validasi akun (tidak langsung redirect ke `/dashboard`).
- Halaman `403` (`resources/views/errors/403.blade.php`) menampilkan pesan akses ditolak beserta tombol menuju `/login`.
- Route `/login` selalu menampilkan form login untuk validasi akun (tidak langsung redirect ke `/dashboard`).
- Halaman `403` (`resources/views/errors/403.blade.php`) menampilkan pesan akses ditolak beserta tombol menuju `/login`.
- Route panel admin (`pelanggan`, `user`, `mitra`, `kurir`, `admin/verification`) dilindungi `checkislogin` + `checkrole:admin`.
- Route `/dashboard` bertindak sebagai dispatcher: `admin` menampilkan `admin.dashboard`, sedangkan `pelanggan`, `mitra`, dan `kurir` diarahkan ke dashboard Lembar masing-masing.
- Route `/lembar/*` dilindungi `checkislogin` + `checkrole:<role>` (`pelanggan`, `mitra`, `kurir`, `admin`). Halaman preview `/lembar` sudah dihapus.
- View duplikat `resources/views/lembar/admin/*` telah dipindahkan ke `resources/views/_archive/lembar-admin/`.

---

## 4. Halaman per Role

### 4.1 Pembeli (Buyer), `/lembar/buyer/`

| URL | Nama route | Fungsi |
|---|---|---|
| `/lembar/buyer/home` | `lembar.buyer.home` | Beranda pembeli |
| `/lembar/buyer/marketplace` | `lembar.buyer.marketplace` | Cari & pilih mitra printing |
| `/lembar/buyer/orders` | `lembar.buyer.orders` | Riwayat & status pesanan |
| `/lembar/buyer/addresses` | `lembar.buyer.addresses` | Kelola alamat pengiriman |
| `/lembar/buyer/profile` | `lembar.buyer.profile` | Profil akun |

### 4.2 Mitra Printing (Partner), `/lembar/partner/`

| URL | Nama route | Fungsi |
|---|---|---|
| `/lembar/partner/dashboard` | `lembar.partner.dashboard` | Ringkasan mitra |
| `/lembar/partner/incoming` | `lembar.partner.incoming` | Pesanan masuk (terima/tolak) |
| `/lembar/partner/queue` | `lembar.partner.queue` | Antrean cetak yang sedang diproses |
| `/lembar/partner/services` | `lembar.partner.services` | Atur layanan, harga, dan kapasitas |
| `/lembar/partner/schedule` | `lembar.partner.schedule` | Jadwal kerja |
| `/lembar/partner/revenue` | `lembar.partner.revenue` | Pendapatan |

### 4.3 Kurir (Courier), `/lembar/courier/`

| URL | Nama route | Fungsi |
|---|---|---|
| `/lembar/courier/dashboard` | `lembar.courier.dashboard` | Ringkasan kurir |
| `/lembar/courier/tasks` | `lembar.courier.tasks` | Tugas antar pesanan |
| `/lembar/courier/history` | `lembar.courier.history` | Riwayat pengantaran |

### 4.4 Administrator (Lembar), `/lembar/admin/`

| URL | Perilaku sekarang | Fungsi yang dituju |
|---|---|---|
| `/lembar/admin/dashboard` | Redirect ke `/dashboard` | Dashboard admin |
| `/lembar/admin/partners` | Redirect ke `/mitra` | Kelola mitra |
| `/lembar/admin/orders` | Render `admin/orders/index` | Pantau pesanan |
| `/lembar/admin/payments` | Render `admin/payments/index` | Verifikasi pembayaran |
| `/lembar/admin/complaints` | Render `admin/complaints/index` | Tindak lanjut pengaduan |

### 4.5 Panel Admin (Laravel), wajib role `admin`

| URL | Fungsi |
|---|---|
| `/dashboard` | Dashboard utama |
| `/pelanggan` (resource) | CRUD data pelanggan, termasuk halaman portfolio |
| `/user` (resource) | CRUD user, dan ganti role lewat `PATCH /user/{id}/role` |
| `/mitra` (resource) | CRUD mitra |
| `/kurir` (resource) | CRUD kurir |
| `/admin/verification` | Daftar akun pending, lalu approve atau reject |

### 4.6 Halaman Publik & Auth

| URL | Fungsi |
|---|---|
| `/` | Beranda publik (`home`) |
| `/login`, `/register`, `/logout` | Autentikasi |
| `POST /question/store`, `GET /question/respon` | Form pertanyaan dan halamannya |

---

## 5. Rekap Fitur per Role

Keterangan status: ✅ = sudah ada backend (controller, model, tabel). 🟡 = baru tampilan atau preview statis.

**Pelanggan (Buyer)**
- ✅ Daftar akun (langsung aktif) dan login. Otomatis membuat profil di tabel `pelanggan`.
- 🟡 Marketplace mitra, pemesanan, riwayat pesanan, alamat, dan profil. Saat ini berupa tampilan.

**Mitra Printing**
- ✅ Daftar akun (status pending). Otomatis membuat data toko di tabel `mitra` dengan harga default (BW Rp300, warna Rp1000, kapasitas maks 6).
- 🟡 Terima atau tolak pesanan, antrean, atur layanan, jadwal, dan pendapatan. Ada banner "mode preview" dan data ilustrasi.

**Kurir**
- ✅ Daftar akun (status pending). Otomatis membuat data di tabel `kurir` dengan status `nonaktif`.
- 🟡 Tugas antar dan riwayat. Dari banner preview, kurir hanya melihat info pengiriman, bukan file dokumen pelanggan.

**Administrator**
- ✅ Verifikasi akun mitra, kurir, dan admin (approve atau reject).
- ✅ CRUD pelanggan, user (termasuk ganti role), mitra, dan kurir.
- 🟡 Pantau pesanan, verifikasi pembayaran, dan pengaduan. Data di halaman ini simulasi.

---

## 6. Catatan Teknis untuk Developer / AI Lain

1. **Belum ada tabel atau model untuk `orders`, `payments`, dan `complaints`.** Halaman terkait hanya view. Fitur pesanan nyata perlu migrasi dan controller baru.
2. **Halaman `/lembar/*` belum diproteksi.** Tidak ada middleware auth atau role. Jika ingin dibatasi, tambahkan `checkislogin` dan `checkrole:<role>` di `routes/web.php`.
3. **`/dashboard` sama untuk semua role** dan menampilkan `admin.dashboard`. Belum ada pemisahan dashboard per role.
4. **Ada duplikasi view admin.** Folder `resources/views/lembar/admin/*.blade.php` belum dipakai controller. Controller memakai `resources/views/admin/*`.
5. **`LembarController` tidak mengambil data dari database.** Semua method hanya `return view(...)`. Data di halaman Lembar masih dummy atau hardcode.
6. **Relasi akun:** `users` dihubungkan ke `pelanggan`, `mitra`, dan `kurir` lewat email (dibuat saat register di `AuthController::register`).
7. **Model `Biodata1083`, `Post1083`, `Story1083`** kemungkinan terkait halaman portfolio mahasiswa (`halaman-mahasiswa*.blade.php`). Belum diverifikasi lebih jauh.

---

## 7. Panduan Edit (cepat)

| Ingin mengubah | Edit file |
|---|---|
| Tambah atau ubah URL Lembar | `routes/web.php` (grup `lembar`) lalu `app/Http/Controllers/LembarController.php` |
| Tampilan halaman pembeli | `resources/views/lembar/buyer/*.blade.php` |
| Tampilan halaman mitra | `resources/views/lembar/partner/*.blade.php` |
| Tampilan halaman kurir | `resources/views/lembar/courier/*.blade.php` |
| Menu sidebar Lembar | `resources/views/components/lembar/sidebar.blade.php` dan JavaScript-nya |
| Login, register, dan aturan status | `app/Http/Controllers/AuthController.php` |
| Verifikasi akun | `app/Http/Controllers/VerificationController.php` dan `resources/views/admin/verification/index.blade.php` |
| CRUD admin | `app/Http/Controllers/{Pelanggan,User,Mitra,Kurir}Controller.php` dan `resources/views/admin/{pelanggan,user,mitra,kurir}/` |
| Fitur pesanan, pembayaran, pengaduan (belum ada) | Buat migrasi, model, dan controller baru |
| Helper role (label, cek role) | `app/Models/User.php` |

---

*README ini dibuat dari pembacaan struktur folder dan kode pada commit `Login`. Jika ada perubahan setelah tanggal update, jalankan ulang pemeriksaan sebelum mengandalkan detail di atas.*
