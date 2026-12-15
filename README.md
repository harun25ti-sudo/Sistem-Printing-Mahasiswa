# Sistem Printing Mahasiswa (Lembar)

> Dokumen handoff untuk AI/developer lain. Berisi peta folder, role, halaman, fitur, dan audit role admin.
> **Update terakhir:** 15 Desember 2026
> **Branch:** `master` (berdasarkan reflog git)
> **Commit terakhir tercatat:** `2ffb65a` (pull origin master)
> **Metode audit:** pembacaan kode statis (routes, controller, middleware, model, migrasi, view). Aplikasi **belum dijalankan** saat audit, jadi status di bagian 8 perlu dikonfirmasi lewat uji manual.

---

## 1. Ringkasan Proyek

Aplikasi web **Laravel** untuk layanan cetak dokumen mahasiswa (brand UI: **Lembar**). Ada dua lapisan tampilan:

1. **Panel Admin (Blade + template DropX)**: dashboard, verifikasi akun, pesanan, pembayaran, komplain, serta CRUD pelanggan/user/mitra/kurir. Bagian ini terhubung ke database lewat controller, tetapi belum seluruhnya berfungsi (lihat bagian 8).
2. **Lembar (prefix `/lembar`)**: antarmuka per role (Pembeli, Mitra Printing, Kurir, Administrator). Halaman Pembeli, Mitra, dan Kurir masih **UI/preview statis**. Halaman admin di `/lembar/admin/*` sudah membaca data dari tabel `orders` dan `complaints`.

Autentikasi memakai tabel `users` dengan kolom `role` (`pelanggan`, `mitra`, `kurir`, `admin`) dan `status` (`pending`, `approved`, `rejected`).

Database yang dikonfigurasi di `.env` adalah **MySQL** (`sistem_printing_mahasiswa`). Ada juga file `database/database.sqlite`, tetapi tidak dipakai oleh konfigurasi aktif.

---

## 2. Peta Folder (yang penting)

| Folder / File | Isi | Catatan untuk editor |
|---|---|---|
| `routes/web.php` | Semua route aplikasi | Sumber kebenaran untuk URL & controller |
| `app/Http/Controllers/` | Controller | `LembarController` (UI Lembar + aksi admin pesanan/pembayaran/komplain), `AuthController`, `DashboardController`, `PelangganController`, `UserController`, `MitraController`, `VerificationController`, `QuestionController`, `HomeController`. **`KurirController` belum ada** (lihat bagian 8). |
| `app/Http/Controllers/` (tidak dipakai) | Sisa versi lama | `MahasiswaController`, `MatakuliahController`, `PegawaiController` tidak ada di `routes/web.php`. |
| `app/Http/Middleware/` | Middleware | `CheckIsLogin` (wajib login), `CheckRole` (cek role, `403` jika tidak sesuai), `EnsureUserRole` |
| `app/Models/` | Model Eloquent | `User`, `Pelanggan`, `Mitra`, `Kurir`, `Order`, `Complaint`, `Biodata1083`, `Post1083`, `Story1083` |
| `database/migrations/` | Skema tabel | Tabel `users` (role & status), `pelanggan`, `mitra`, `kurir`, `orders`, `complaints`, serta tabel portfolio mahasiswa |
| `database/seeders/` | Data awal | `DatabaseSeeder.php` (admin, pelanggan, mitra, kurir), `OrderSeeder.php`, `ComplaintSeeder.php`, `CreatePelangganDummy.php` |
| `resources/views/admin/` | View panel admin (**folder utama**) | Yang ada: `dashboard`, `orders`, `payments`, `complaints`, `verification`. |
| `resources/resources/views/admin/` | **Salah tempat** | Berisi `pelanggan/*` dan `user/*` (create, edit, index, portfolio), serta `dashboard.blade.php`. Laravel tidak membaca folder ini. Pindahkan ke `resources/views/admin/`. |
| `resources/views/layouts/admin/` | Layout panel admin | `app`, `sidebar`, `header`, `css`, `js`, `footer`. Sidebar dan header berisi logika notifikasi dan pencarian. |
| `resources/views/lembar/` | UI Lembar per role | Subfolder: `buyer`, `partner`, `courier`, plus `index.blade.php` |
| `resources/views/components/lembar/` | Komponen UI Lembar | `sidebar`, `topbar`, `modals`. Menu sidebar diisi lewat JavaScript |
| `resources/views/_archive/lembar-admin/` | Arsip view lama | Tidak dipakai, boleh dihapus setelah dipastikan |
| `resources/views/` (root) | Halaman publik | `home`, `welcome`, `halaman-mahasiswa*`, `halaman-about`, `home-question-respon` |
| `public/` | Entry point web | `index.php`, `assets/`, `assets-admin/`, `storage/` |
| `public/storage/` | Upload | Folder `kurir/` dan `mitra/` ada, folder `pelanggan/` dibuat saat upload pertama |
| `dropx-admin-v1.0.0/` | Template admin mentah (sumber) | Jangan diedit untuk fitur app. Ambil komponen seperlunya |
| `volt-template/` | Template UI mentah (sumber) | Sama seperti di atas, sebagai referensi tampilan |
| `sidebarMenu.php` | Sisa template Volt di root | **Tidak dipakai** layout admin (layout memakai `layouts/admin/sidebar`). Berisi teks contoh "Hi, Jane". Aman dihapus. |
| `Montserrat (font)/` | File font | Aset tipografi |
| `NotionBPF/` | Materi kuliah (markdown) | **Bukan bagian aplikasi**, bisa diabaikan saat coding |
| `tests/Feature/RoleAccessTest.php` | Test akses role | Ada, tetapi beberapa asersinya tidak sesuai kode saat ini (lihat bagian 8) |
| `storage/logs/laravel.log` | Log Laravel | Berisi `ParseError` lama di `routes/web.php` baris 93 (14 Des 2026, marker konflik `<<`). File routes saat audit sudah bersih, tetapi pastikan tidak ada merge marker tersisa |
| `vendor/`, `.git/` | Dependensi & git | **Jangan diedit** |

## 3. Role & Akses

| Role (UI) | Nilai di DB | Status saat daftar | Akses utama |
|---|---|---|---|
| Pelanggan / Pembeli | `pelanggan` | `approved` (langsung aktif) | `/lembar/buyer/*` |
| Mitra Printing | `mitra` | `pending` (tunggu verifikasi admin) | `/lembar/partner/*` |
| Kurir Pengantar | `kurir` | `pending` (tunggu verifikasi admin) | `/lembar/courier/*` |
| Administrator | `admin` | `pending` (tunggu verifikasi admin) | `/lembar/admin/*`, route CRUD (`pelanggan`, `user`, `mitra`, `kurir`, `admin/verification`) |

Aturan akses yang berlaku sekarang:

- Login ditolak jika `status = pending` atau `status = rejected` (`AuthController::login`).
- Route `/lembar/*` dilindungi `checkislogin` + `checkrole:<role>`.
- Route panel admin (`pelanggan`, `user`, `mitra`, `kurir`, `admin/verification`) dilindungi `checkislogin` + `checkrole:admin`.
- **Route `/dashboard` sudah memisahkan role:** `DashboardController::index` mengarahkan `pelanggan` ke `lembar.buyer.home`, `mitra` ke `lembar.partner.dashboard`, `kurir` ke `lembar.courier.dashboard`, dan `admin` ke `admin.dashboard`. `/dashboard/export` dilindungi `checkrole:admin`.
- Halaman `403` (`resources/views/errors/403.blade.php`) menampilkan pesan akses ditolak.
- Pendaftaran publik (`/register`) mengizinkan pilihan role `admin`. Akunnya berstatus `pending` dan harus disetujui admin lain.

---

## 4. Halaman per Role

### 4.1 Pembeli (Buyer), `/lembar/buyer/`

| URL | Nama route | Fungsi | Status |
|---|---|---|---|
| `/lembar/buyer/home` | `lembar.buyer.home` | Beranda pembeli (statistik & pesanan terbaru dari DB) | ✅ |
| `/lembar/buyer/marketplace` | `lembar.buyer.marketplace` | Cari & pilih mitra printing (filter & sort DB) | ✅ |
| `/lembar/buyer/orders` | `lembar.buyer.orders` | Riwayat, buat pesanan cetak, & upload bukti bayar | ✅ |
| `/lembar/buyer/addresses` | `lembar.buyer.addresses` | Kelola alamat pengiriman (CRUD + alamat utama) | ✅ |
| `/lembar/buyer/profile` | `lembar.buyer.profile` | Profil akun pembeli (update nama, email, telepon) | ✅ |

### 4.2 Mitra Printing (Partner), `/lembar/partner/`

| URL | Nama route | Fungsi | Status |
|---|---|---|---|
| `/lembar/partner/dashboard` | `lembar.partner.dashboard` | Ringkasan mitra (statistik & pesanan terbaru dari DB) | ✅ |
| `/lembar/partner/incoming` | `lembar.partner.incoming` | Pesanan masuk (terima/tolak ke DB) | ✅ |
| `/lembar/partner/queue` | `lembar.partner.queue` | Antrean cetak (tandai siap diantar ke DB) | ✅ |
| `/lembar/partner/services` | `lembar.partner.services` | Atur layanan & harga (update `mitra` di DB) | ✅ |
| `/lembar/partner/schedule` | `lembar.partner.schedule` | Jadwal & kapasitas (update status & kapasitas di DB) | ✅ |
| `/lembar/partner/revenue` | `lembar.partner.revenue` | Pendapatan terverifikasi dari DB | ✅ |

### 4.3 Kurir (Courier), `/lembar/courier/`

| URL | Nama route | Fungsi | Status |
|---|---|---|---|
| `/lembar/courier/dashboard` | `lembar.courier.dashboard` | Ringkasan kurir (siap antar & selesai dari DB) | ✅ |
| `/lembar/courier/tasks` | `lembar.courier.tasks` | Tugas antar pesanan (tandai selesai di DB) | ✅ |
| `/lembar/courier/history` | `lembar.courier.history` | Riwayat pengantaran selesai dari DB | ✅ |

### 4.4 Administrator (Lembar), `/lembar/admin/`

| URL | Perilaku sekarang | Status |
|---|---|---|
| `/lembar/admin/dashboard` | Redirect ke `/dashboard` | Berfungsi, tetapi `/dashboard` belum dibatasi role |
| `/lembar/admin/partners` | Redirect ke `mitra.index` (view belum ada) | ❌ Error |
| `/lembar/admin/orders` | Render `admin/orders/index` dengan data tabel `orders` | ✅ |
| `/lembar/admin/payments` | Render `admin/payments/index` | ⚠️ |
| `PATCH /lembar/admin/payments/{id}/verify` | Set `payment_status = verified`, `status = menunggu_mitra` | ✅ |
| `PATCH /lembar/admin/payments/{id}/reject` | Set `payment_status = rejected`, `status = dibatalkan` | ✅ |
| `/lembar/admin/complaints` | Render `admin/complaints/index` | ⚠️ |
| `PATCH /lembar/admin/complaints/{id}/reprint` | Set `status = reprint_ordered` | ✅ (efek terbatas) |
| `PATCH /lembar/admin/complaints/{id}/resolve` | Set `status = resolved` | ✅ |

### 4.5 Panel Admin (Laravel), wajib role `admin`

| URL | Fungsi | Status |
|---|---|---|
| `/dashboard` | Dashboard utama (statistik, grafik, tabel pesanan) | ⚠️ |
| `/dashboard/export` | Unduh CSV seluruh pesanan | ⚠️ (tidak dibatasi role) |
| `/pelanggan` (resource) | CRUD pelanggan, termasuk portfolio | ❌ View salah folder |
| `/user` (resource) | CRUD user + `PATCH /user/{id}/role` | ❌ View salah folder |
| `/mitra` (resource) | CRUD mitra | ❌ View tidak ada |
| `/kurir` (resource) | CRUD kurir | ❌ Controller tidak ada |
| `/admin/verification` | Daftar akun pending, lalu approve/reject | ✅ |

### 4.6 Halaman Publik & Auth

| URL | Fungsi |
|---|---|
| `/` | Beranda publik (`home`) |
| `/login`, `/register`, `POST /logout` | Autentikasi |
| `POST /question/store`, `GET /question/respon` | Form pertanyaan dan halamannya |

## 5. Rekap Fitur per Role

Keterangan status: ✅ berfungsi, ⚠️ berfungsi sebagian atau ada masalah, 🟡 hanya tampilan (statis/hardcode), ❌ rusak atau tidak bisa dibuka.

**Pelanggan (Buyer)**
- ✅ Daftar akun (langsung aktif) dan login. Profil otomatis dibuat di tabel `pelanggan`.
- 🟡 Marketplace, pemesanan, riwayat pesanan, alamat, dan profil. Masih tampilan.

**Mitra Printing**
- ✅ Daftar akun (status pending). Data toko otomatis dibuat di tabel `mitra` dengan harga default (BW Rp300, warna Rp1000, kapasitas maks 6).
- 🟡 Terima/tolak pesanan, antrean, layanan, jadwal, dan pendapatan. Masih tampilan.

**Kurir**
- ✅ Daftar akun (status pending). Data otomatis dibuat di tabel `kurir` dengan status `nonaktif`.
- 🟡 Tugas antar dan riwayat. Masih tampilan.

**Administrator**
- ⚠️ Dashboard statistik (lihat bagian 8).
- ✅ Verifikasi akun mitra, kurir, dan admin (approve/reject, sinkron ke tabel `mitra`/`kurir`).
- ✅ Pantau semua pesanan (daftar, filter, pencarian, counter).
- ⚠️ Verifikasi pembayaran (aksi berjalan, tetapi daftar dan bukti bermasalah).
- ⚠️ Komplain (aksi berjalan, lampiran hanya teks).
- ❌ CRUD pelanggan, user, mitra, dan kurir (view atau controller belum lengkap).

---

## 6. Catatan Teknis untuk Developer / AI Lain

1. **Tabel `orders` dan `complaints` sudah ada** (migrasi `2026_12_03_*`) dan dipakai halaman admin. Halaman pembeli, mitra, dan kurir belum membaca tabel ini.
2. **Halaman `/lembar/buyer|partner|courier/*` masih statis.** Controller hanya `return view(...)` tanpa query data. Route-nya sudah diproteksi role.
3. **`/dashboard` belum dipisah per role** dan belum dibatasi role admin (lihat K1).
4. **Relasi akun:** `users` dihubungkan ke `pelanggan`, `mitra`, dan `kurir` lewat **email**. Tidak ada foreign key. Pembuatan dan penghapusan di salah satu tabel tidak otomatis mengubah tabel lain.
5. **Status `payment_status` default `pending`** untuk semua pesanan baru, termasuk pesanan yang belum mengunggah bukti bayar (lihat M4).
6. **Lampiran dan bukti transfer** disimpan sebagai string nama file. Belum ada alur upload dan tampil untuk file ini.
7. **Model `Biodata1083`, `Post1083`, `Story1083`** terkait halaman portfolio mahasiswa (`halaman-mahasiswa*.blade.php`). Belum diverifikasi lebih jauh.
8. **Library front-end dimuat dari CDN tanpa versi pin:** Lucide (`unpkg.com/lucide@latest`) dan Chart.js (`cdn.jsdelivr.net/npm/chart.js`).
9. **Seeder** membuat akun default dengan password yang sama untuk semua role. Ganti sebelum dipakai di server publik.

---

## 7. Panduan Edit (cepat)

| Ingin mengubah | Edit file |
|---|---|
| Tambah atau ubah URL Lembar | `routes/web.php` (grup `lembar`) lalu `app/Http/Controllers/LembarController.php` |
| Tampilan halaman pembeli | `resources/views/lembar/buyer/*.blade.php` |
| Tampilan halaman mitra | `resources/views/lembar/partner/*.blade.php` |
| Tampilan halaman kurir | `resources/views/lembar/courier/*.blade.php` |
| Menu sidebar admin | `resources/views/layouts/admin/sidebar.blade.php` |
| Notifikasi dan pencarian admin | `resources/views/layouts/admin/header.blade.php` |
| Login, register, dan aturan status | `app/Http/Controllers/AuthController.php` |
| Verifikasi akun | `app/Http/Controllers/VerificationController.php` dan `resources/views/admin/verification/index.blade.php` |
| Dashboard admin dan export | `app/Http/Controllers/DashboardController.php` dan `resources/views/admin/dashboard.blade.php` |
| CRUD admin | `app/Http/Controllers/{Pelanggan,User,Mitra,Kurir}Controller.php` dan `resources/views/admin/{pelanggan,user,mitra,kurir}/` |
| Helper role (label, cek role) | `app/Models/User.php` |

## 8. Audit Fitur Role Admin

### 8.1 Ringkasan Status

| # | Fitur | Yang ditampilkan / dilakukan | Status | Catatan singkat |
|---|---|---|---|---|
| 1 | Login & logout admin | Login, logout, nama dan role di header/sidebar, waktu login terakhir | ✅ | Akun pending/rejected ditolak saat login |
| 2 | Dashboard: kartu statistik | Total pendapatan terverifikasi, pelanggan terdaftar, total pesanan, tingkat ketepatan | ⚠️ | Rumus "tingkat ketepatan" salah |
| 3 | Dashboard: grafik aktivitas | Jumlah pesanan per hari (Sen–Min) dari DB | ⚠️ | Label "7 hari terakhir", tetapi data semua waktu |
| 4 | Dashboard: pesanan terbaru | 5 pesanan terakhir dari tabel `orders` | ✅ | |
| 5 | Dashboard: aktivitas terkini | Pesanan terbaru, jumlah akun pending, komplain terbaru | ✅ | |
| 6 | Dashboard: panel statis | Kategori layanan (%), kepuasan 96.8%, waktu cetak 5.4 menit, info printer, badge "Live" | 🟡 | Angka dan teks ditulis langsung di view |
| 7 | Dashboard: tombol "Tambah Pelanggan" | Menuju `pelanggan.create` | ❌ | View ada di folder salah |
| 8 | Export laporan CSV | Unduh CSV semua pesanan | ⚠️ | Berfungsi, tetapi bisa diakses semua role yang login (K1) |
| 9 | Notifikasi header | Lonceng dengan 3 sumber: akun pending, pembayaran pending, komplain aktif | ❌ | Error saat ada akun pending (K2) |
| 10 | Pencarian global (Ctrl+K) | Cari pesanan | ⚠️ | Placeholder menyebut "mitra", padahal hanya mencari pesanan |
| 11 | Verifikasi akun | Daftar mitra/kurir/admin, filter role, counter, approve/reject, sinkron ke `mitra`/`kurir` | ✅ | Tidak ada detail dokumen untuk diperiksa |
| 12 | Semua pesanan | Daftar, filter (Semua/Berjalan/Selesai), pencarian, counter, tombol Detail | ⚠️ | Detail memakai `alert()`, tanpa paging, admin tidak bisa ubah status |
| 13 | Verifikasi pembayaran | Daftar pembayaran menunggu, bukti, verifikasi dan tolak, riwayat | ⚠️ | Daftar pending salah (M4), bukti hanya nama file (M5) |
| 14 | Komplain | Daftar komplain aktif dan selesai, perintah cetak ulang, selesaikan kasus | ⚠️ | Aksi berjalan, tetapi efeknya terbatas (M7) |
| 15 | Menu sidebar "Pembayaran" | Badge jumlah pembayaran | 🟡 | Angka `1` ditulis tetap |
| 16 | CRUD pelanggan | Daftar (filter gender, pencarian, paging), tambah, ubah, hapus, portfolio | ❌ | Controller lengkap, tetapi view berada di folder salah |
| 17 | CRUD user + ganti role cepat | Daftar, tambah, ubah, hapus, ganti role | ❌ | Controller lengkap, tetapi view berada di folder salah. Tidak ada guard untuk diri sendiri (M8) |
| 18 | CRUD mitra | Daftar, tambah, ubah, hapus, upload foto | ❌ | View index/create/edit/show tidak ada |
| 19 | CRUD kurir | Daftar, tambah, ubah, hapus | ❌ | `KurirController.php` tidak ada, view juga tidak ada |
| 20 | `/lembar/admin/partners` | Harus menampilkan daftar mitra | ❌ | Redirect ke `mitra.index` yang viewnya tidak ada |
| 21 | Menu sidebar CRUD | Pelanggan, User, Mitra, Kurir | ❌ | Tidak ada di sidebar, hanya bisa diakses lewat URL |

Ringkasan jumlah: ✅ 4 fitur, ⚠️ 7 fitur, 🟡 2 fitur, ❌ 8 fitur (total 21).

### 8.2 Penjelasan Fitur yang Berfungsi (✅) dan Aksi yang Berjalan

**Login & logout.** `AuthController::login` memakai `Auth::attempt`, menolak akun `pending` dan `rejected`, lalu menyimpan `last_login` di session. Logout menghapus session dan membuat token baru. Nama dan role admin tampil di sidebar dan header.

**Pesanan terbaru dan aktivitas terkini.** Diambil dari tabel `orders` dan `complaints` dengan query nyata. Badge status dipetakan dari kolom `status` pesanan.

**Verifikasi akun.** `VerificationController` memiliki filter per role (`all`, `mitra`, `kurir`, `admin`), counter total/pending/approved/rejected, dan aksi approve/reject. Saat approve atau reject akun mitra atau kurir, status di tabel `mitra` atau `kurir` ikut diubah (dicocokkan lewat email). Ini fitur paling lengkap di panel admin.

**Semua pesanan.** Filter `berjalan` dan `selesai`, pencarian di `order_number`, `buyer_name`, `partner_name`, dan `file_name`, serta counter. Status dipetakan ke label dan warna. Data diambil dari tabel `orders`.

**Aksi pembayaran (verifikasi dan tolak).** Route dan nama route sudah benar. Verifikasi mengubah `payment_status` menjadi `verified` dan `status` menjadi `menunggu_mitra`. Tolak mengubah ke `rejected` dan `dibatalkan`.

**Aksi komplain (cetak ulang dan selesaikan).** Route dan nama route sudah benar. Kolom `ticket_number`, `reporter_name`, `partner_name`, `message`, dan `order_status_note` sesuai migrasi.

**Export CSV.** `DashboardController::exportLaporan` menghasilkan CSV dengan header dan kolom yang benar. Akses ke route ini bermasalah (lihat K1).

**Sidebar dan logout.** Menu Dashboard, Verifikasi akun, Semua pesanan, Pembayaran, dan Komplain mengarah ke route yang valid. Tombol logout memakai form POST dengan CSRF.

### 8.3 Fitur yang Bermasalah, Berfungsi Sebagian, atau Hanya Tampilan

**Dashboard: kartu statistik (⚠️).** Pendapatan dihitung dari `Order` dengan `payment_status = verified`, jadi sudah benar. Namun kartu "Tingkat Ketepatan Waktu" memakai rumus `(total pesanan − komplain belum resolved) / total pesanan`. Ini mengukur komplain, bukan ketepatan waktu. Data waktu selesai tidak pernah dicatat, sehingga metrik "ketepatan waktu" belum bisa dihitung dengan benar.

**Dashboard: grafik (⚠️).** Query memakai `DAYOFWEEK()` (sintaks MySQL) dan dikelompokkan per hari dari semua pesanan sepanjang waktu. Judul kartu menulis "7 Hari Terakhir", padahal tidak ada filter tanggal. Grafik ini akan terus bertambah seiring waktu, bukan menampilkan seminggu terakhir.

**Dashboard: panel statis (🟡).** Bagian berikut ditulis langsung di view dan tidak berasal dari database:
- Progress bar "Kategori Layanan" (82%, 65%, 91%, 48%).
- "Kepuasan Pelanggan 96.8% (Rating 4.9)".
- "Rata-rata Waktu Cetak 5.4 Menit".
- Teks "Mesin Cetak Printer 01 dan 03 beroperasi optimal".
- Label "Live" dengan animasi pulse, dan teks "Pembaruan sistem real-time" (tidak ada koneksi real-time, hanya render saat halaman dibuka).

**Dashboard: tombol "Tambah Pelanggan" (❌).** Menuju `route('pelanggan.create')`. View `admin.pelanggan.create` berada di `resources/resources/views`, bukan di `resources/views`, sehingga tidak ditemukan.

**Export CSV (⚠️).** Fungsinya benar, tetapi route `/dashboard/export` hanya dilindungi `checkislogin`. Semua pengguna yang login bisa mengunduh seluruh data pesanan, termasuk nama pembeli, mitra, dan total transaksi. Selain itu, nilai CSV tidak di-escape. Nilai yang diawali `=`, `+`, `-`, atau `@` berisiko menjadi formula di Excel.

**Notifikasi header (❌).** `header.blade.php` memanggil `route('lembar.admin.verification')` untuk setiap akun pending. Route itu tidak terdaftar, karena nama yang benar adalah `admin.verification.index`. Akibatnya **setiap halaman admin error** (RouteNotFoundException) begitu ada satu akun pending, misalnya saat mitra baru mendaftar. Ini bug paling berdampak pada panel admin.

**Pencarian global (⚠️).** Input di header mengarah ke `/lembar/admin/orders?q=`. Hasilnya hanya pesanan. Placeholder "Cari mitra atau pesanan... (Ctrl+K)" membuat pengguna mengira mitra juga dicari.

**Verifikasi akun (✅, dengan catatan).** Yang kurang hanya informasi. Halaman hanya menampilkan nama, email, telepon, dan alamat. Tidak ada dokumen atau data pendukung yang bisa diperiksa, padahal teks halaman meminta admin "memastikan informasi mitra dan kurir telah diperiksa". Tidak ada alasan penolakan yang disimpan. Admin juga bisa menyetujui akun `admin` tanpa pemeriksaan tambahan.

**Semua pesanan (⚠️).**
- Tombol **Detail** memakai `alert()` dengan string hasil interpolasi Blade. Nama pembeli atau file yang mengandung tanda kutip akan merusak JavaScript.
- Tidak ada paging. Semua data diambil dengan `get()`.
- Admin tidak bisa mengubah status pesanan secara manual (misalnya dari sedang dicetak ke selesai).
- Filter "Berjalan" mencakup status `menunggu_bayar`, sehingga pesanan yang belum dibayar ikut terhitung sebagai aktif.

**Verifikasi pembayaran (⚠️).**
- **M4:** daftar "pending" mengambil semua order dengan `payment_status = pending`. Kolom ini default `pending` sejak awal, sehingga pesanan yang belum mengunggah bukti bayar ikut muncul sebagai "menunggu verifikasi". Admin bisa memverifikasi pesanan tanpa bukti.
- **M5:** bukti transfer hanya ditampilkan sebagai nama file (`payment_proof`). Admin tidak bisa melihat gambar atau PDF bukti transfer. Belum ada alur upload dari pembeli.
- Tombol **Verifikasi Sekarang** tidak memeriksa apakah bukti ada atau nominal sudah sesuai.
- Badge "1" di sidebar ditulis tetap (🟡), tidak dihitung dari data.

**Komplain (⚠️).**
- **M5 (lanjutan):** lampiran komplain hanya nama file tanpa upload dan tanpa tampilan gambar.
- **M7:** aksi "Perintahkan Cetak Ulang" hanya mengubah `status` komplain menjadi `reprint_ordered` dan mengisi `order_status_note`. Tidak ada pesanan baru dibuat, status pesanan di tabel `orders` tidak berubah, dan mitra tidak diberi tahu (halaman mitra masih statis).
- Tidak ada route untuk membuat komplain dari sisi pembeli atau mitra. Data komplain hanya bisa diisi lewat seeder atau langsung di database.
- Teks pesan komplain ditampilkan di dalam tanda kutip. Karena escape Blade tetap aktif, ini aman dari XSS, tetapi tampilannya tidak rapi jika pesan berisi tanda kutip.

**Sidebar (🟡 / ❌).** Menu hanya memuat 5 item. Halaman Pelanggan, User, Mitra, dan Kurir tidak punya menu, sehingga admin hanya bisa membukanya dengan mengetik URL.

**CRUD pelanggan (❌).** Controller `PelangganController` lengkap: filter gender, pencarian di `first_name`/`last_name`/`email`, paging 10, upload profil/banner/CV dengan hapus file lama, dan hapus data beserta file. Namun semua view (index, create, edit, portfolio) berada di `resources/resources/views/admin/pelanggan/`. Akibatnya semua halaman ini tidak bisa dibuka. Tabel `pelanggan` juga tidak sinkron dengan `users`: hapus pelanggan tidak menghapus akun login.

**CRUD user (❌).** `UserController` sudah benar dari sisi logika: validasi role dengan `in:`, password opsional saat update, dan ganti role cepat lewat `PATCH /user/{id}/role`. View berada di folder yang salah. Tidak ada aturan yang mencegah admin menurunkan role atau menghapus akunnya sendiri (M8). Jika admin terakhir melakukan itu, sistem kehilangan admin. Hapus user juga tidak membersihkan data di `pelanggan`, `mitra`, atau `kurir`.

**CRUD mitra (❌).** `MitraController` lengkap, termasuk upload foto dan validasi harga dan kapasitas. View `index`, `create`, `edit`, dan `show` tidak ada di folder mana pun. Menambah mitra lewat admin tidak membuat akun login (`users`), jadi mitra yang dibuat admin tidak bisa login.

**CRUD kurir (❌).** `KurirController.php` tidak ada di `app/Http/Controllers/`. Route `resource('kurir')` tetap terdaftar, tetapi setiap request ke `/kurir` gagal dengan "Target class does not exist". Tidak ada view kurir untuk admin.

**`/lembar/admin/partners` (❌).** Route ini hanya redirect ke `mitra.index`. Karena view mitra tidak ada, halaman tujuan error.

**Registrasi role admin (⚠️).** Form register publik menerima `role = admin`. Akun ini `pending` dan butuh persetujuan admin lain, tetapi tetap berarti siapa pun bisa mengajukan diri sebagai admin. Sebaiknya opsi admin dihapus dari form publik dan admin dibuat lewat seeder atau panel CRUD user.

### 8.4 Daftar Temuan

Temuan diberi kode agar mudah dirujuk di issue atau commit.

**Kritis (crash atau celah keamanan)**

- **K1 Keamanan, tinggi.** `/dashboard` dan `/dashboard/export` berada di grup `checkislogin` tanpa `checkrole:admin`. Pelanggan, mitra, dan kurir yang login bisa melihat statistik dan mengunduh CSV seluruh pesanan. Perbaikan: pindahkan dua route itu ke dalam grup `checkrole:admin`.
- **K2 Crash.** `header.blade.php` memakai `route('lembar.admin.verification')`, yang tidak terdaftar. Setiap halaman admin error saat ada akun pending. Perbaikan: ganti dengan `route('admin.verification.index')`. Route yang sama juga perlu dicek di blade lain.
- **K3 Crash.** `KurirController` tidak ada, dan view kurir untuk admin juga tidak ada. Perbaikan: buat controller dan view, atau hapus `Route::resource('kurir')` dan menu terkait jika fitur ini belum dibutuhkan.
- **K4 Crash.** View `admin.pelanggan.*` dan `admin.user.*` ada di `resources/resources/views`, bukan di `resources/views`. View `admin.mitra.*` tidak ada sama sekali. Perbaikan: pindahkan folder yang salah ke `resources/views/admin/`, lalu buat view mitra.
- **K5 Test gagal (perkiraan).** `tests/Feature/RoleAccessTest.php` tidak sesuai kode saat ini. Test `test_dashboard_dispatches_by_role` mengharapkan pelanggan diarahkan ke `/lembar/buyer/home`, padahal `/dashboard` merender halaman admin (200). Test `test_roles_can_access_own_routes...` mengharapkan admin mendapat 200 di `/lembar/admin/partners`, padahal route itu redirect ke view yang tidak ada. Perbaikan: sesuaikan test dengan perilaku yang diinginkan setelah K1 dan K4 diperbaiki. Hasil ini belum dikonfirmasi dengan menjalankan `php artisan test`.

**Sedang (data salah, alur tidak lengkap, atau integritas data)**

- **M1 Metrik salah.** Rumus "Tingkat Ketepatan Waktu" tidak mengukur ketepatan waktu (lihat 8.3). Perbaikan: tambahkan kolom waktu selesai dan hitung dari situ, atau ubah label kartu.
- **M2 Label grafik salah.** Grafik "7 Hari Terakhir" menghitung semua waktu. Perbaikan: tambahkan filter `created_at >= now()->subDays(7)` dan urutkan per tanggal, bukan per hari dalam minggu.
- **M3 Data palsu di tampilan.** Kategori layanan, kepuasan, waktu cetak, status printer, dan badge sidebar ditulis manual. Perbaikan: hapus atau tandai sebagai contoh, lalu ambil dari DB bila data tersedia.
- **M4 Daftar pembayaran salah.** `payment_status` default `pending` untuk semua pesanan. Perbaikan: beri default `belum_bayar`, atau filter `payment_proof IS NOT NULL` pada daftar verifikasi.
- **M5 Bukti dan lampiran tidak bisa dilihat.** Kolom `payment_proof` dan `attachments` hanya berisi nama file. Perbaikan: tambahkan upload (validasi mime dan ukuran), simpan di disk `public`, dan tampilkan pratinjau di halaman admin.
- **M6 Detail pesanan rawan rusak.** Tombol Detail memakai `alert()` dengan data hasil interpolasi. Perbaikan: pakai modal dan `data-*` attribute, atau halaman detail. Tambahkan juga paging pada daftar pesanan.
- **M7 Cetak ulang tidak berdampak ke pesanan.** Aksi komplain hanya mengubah status komplain. Perbaikan: ubah status pesanan (misalnya kembali ke `sedang_dicetak`), dan buat alur notifikasi ke mitra.
- **M8 Admin bisa mengunci diri.** Tidak ada guard saat admin mengubah role atau menghapus akunnya sendiri, dan tidak ada pengecekan jumlah admin tersisa. Perbaikan: larang ubah atau hapus akun sendiri, dan larang menurunkan admin terakhir.
- **M9 Data antar tabel tidak sinkron.** Relasi `users` ke `pelanggan`, `mitra`, dan `kurir` hanya lewat email tanpa foreign key. Hapus user tidak menghapus data profil. Admin yang membuat mitra baru tidak membuat akun login. Perbaikan: gunakan `user_id` sebagai foreign key, atau bungkus pembuatan dan penghapusan dalam transaksi yang mengubah kedua tabel.
- **M10 Role admin bisa diajukan publik.** Form register menerima role `admin`. Perbaikan: hapus opsi admin dari form publik.

**Rendah (kerapian, konsistensi, dan keamanan operasional)**

- **L1** Route duplikat: `dashboard` didaftarkan dua kali (`dashboard` dan `/dashboard`), dan `lembar/admin/complaints` juga dua kali. Hapus salah satu.
- **L2** Sidebar memakai URL hardcode `url('lembar/admin/...')`. Ganti dengan `route()`.
- **L3** Placeholder pencarian header menyebut "mitra", padahal hanya mencari pesanan.
- **L4** Tidak ada paging di daftar pesanan, pembayaran, dan komplain.
- **L5** CSV export belum di-escape terhadap formula injection (`=`, `+`, `-`, `@` di awal sel).
- **L6** Lucide dan Chart.js dimuat dari CDN tanpa versi pin. Pin versi atau pindahkan ke build Vite.
- **L7** Seeder membuat semua akun dengan password default yang sama dan mencantumkan email admin di kode. Ganti sebelum dipakai di server publik.
- **L8** Sisa file yang tidak dipakai: `sidebarMenu.php`, `resources/views/_archive/`, `MahasiswaController`, `MatakuliahController`, `PegawaiController`, dan `resources/resources/` setelah dipindahkan. Hapus setelah dipastikan.

### 8.5 Urutan Perbaikan yang Disarankan

1. **K2**: ganti nama route di `header.blade.php`. Ini perbaikan satu baris yang menghentikan crash di semua halaman admin.
2. **K1**: pindahkan `/dashboard` dan `/dashboard/export` ke grup `checkrole:admin`. Ini menutup celah data pesanan.
3. **K4**: pindahkan folder view yang salah, lalu buat view mitra. Setelah itu halaman pelanggan, user, dan mitra bisa dibuka.
4. **K3**: buat `KurirController` dan view kurir, atau nonaktifkan fitur kurir untuk admin dulu.
5. **K5**: jalankan `php artisan route:list` dan `php artisan test`, lalu sesuaikan test dengan perilaku yang disepakati.
6. **M4, M5, M7**: rapikan alur pembayaran dan komplain. Fitur ini inti bisnis panel admin.
7. **M1, M2, M3**: buat metrik dashboard jujur, baik dari data nyata maupun dengan label yang jelas sebagai contoh.
8. **M8, M9**: amankan integritas data user dan relasi antar tabel.
9. **M6, M10, L1–L8**: perbaikan kualitas dan kerapian.

### 8.6 Checklist Uji Manual

Jalankan setelah perbaikan. Gunakan akun seeder untuk setiap role.

- [ ] Login admin, lalu buka setiap menu sidebar (Dashboard, Verifikasi, Pesanan, Pembayaran, Komplain) tanpa error.
- [ ] Daftarkan satu akun mitra baru, lalu pastikan semua halaman admin tetap bisa dibuka dan lonceng menampilkan notifikasi (K2).
- [ ] Login sebagai pelanggan, lalu buka `/dashboard` dan `/dashboard/export`. Hasil yang benar adalah 403 (K1).
- [ ] Buka `/pelanggan`, `/user`, `/mitra`, `/kurir`, dan `/lembar/admin/partners` sebagai admin. Catat mana yang error (K3, K4).
- [ ] Tambah pelanggan lewat tombol di dashboard, lalu edit dan hapus. Pastikan file profil ikut terhapus.
- [ ] Tambah user dengan role mitra lewat CRUD user. Cek apakah bisa login (M9).
- [ ] Coba ubah role diri sendiri menjadi pelanggan. Sistem seharusnya menolak (M8).
- [ ] Setujui dan tolak akun mitra, lalu cek status di tabel `mitra` (sinkronisasi email).
- [ ] Buat pesanan tanpa bukti bayar, lalu cek apakah muncul di daftar verifikasi pembayaran (M4).
- [ ] Klik Detail pada pesanan yang nama pembelinya mengandung tanda kutip satu (M6).
- [ ] Jalankan `php artisan route:list` dan `php artisan test` dan catat hasilnya di bagian ini.

