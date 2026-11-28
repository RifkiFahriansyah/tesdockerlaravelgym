# ApexFit Gym — Aplikasi Pendaftaran & Verifikasi Anggota Gym

Aplikasi web dinamis berbasis **Laravel** dan **MySQL** untuk mengelola proses pendaftaran anggota gym secara bertahap dan terverifikasi, mulai dari pendaftaran akun, pengajuan keanggotaan, konfirmasi pembayaran beserta bukti bayar, hingga aktivasi keanggotaan dan publikasi pengumuman.

Proyek ini disusun mengacu pada `rule.md` (formulir FR.IA.04A skema Pengembang Web `621/UMDP/XI/Q/2022`).

---

## 1. Tujuan, Peran, dan Teknologi

### Tujuan Aplikasi
Menyediakan alur pendaftaran anggota gym yang transparan dan aman dengan pemisahan status pada setiap tahapan (**Akun → Pendaftaran Member → Pembayaran**), dilengkapi otorisasi berbasis peran, verifikasi admin dengan alasan penolakan yang jelas, serta tampilan publik bertema gelap dengan aksen lime dan dashboard berlatar terang yang nyaman dibaca.

### Peran Pengguna
| Peran | Kemampuan Utama |
| --- | --- |
| **Calon Member (`member`)** | Mendaftar akun, memantau status akun melalui tautan acak, login setelah akun disetujui, mengajukan pendaftaran member baru, memantau status pengajuan, mengirim konfirmasi & bukti pembayaran (serta konfirmasi ulang jika ditolak), dan membaca pengumuman. |
| **Admin (`admin`)** | Login ke panel admin, meninjau detail & menyetujui/menolak pendaftaran akun (dengan alasan wajib saat menolak), meninjau detail & menyetujui/menolak pengajuan member, meninjau bukti bayar & menyetujui/menolak pembayaran (mengaktifkan keanggotaan dalam transaksi database), serta melakukan CRUD pengumuman. |

### Teknologi & Alasan Pemilihan Dependensi
| Komponen | Pilihan | Alasan Singkat |
| --- | --- | --- |
| Framework Backend | **Laravel 13** (`laravel/framework`) | Menyediakan routing, Eloquent ORM, validasi form, autentikasi sesi, middleware otorisasi, dan transaksi database secara terintegrasi. |
| Bahasa Server | **PHP 8.3+** (teruji pada **PHP 8.6.0**) | Performa tinggi, dukungan tipe ketat, dan kompatibel penuh dengan Laravel 13. |
| Basis Data | **MySQL 8.0** | Relasional, mendukung foreign key constraint dan transaksi ACID untuk sinkronisasi pembayaran dan aktivasi keanggotaan. |
| Framework CSS | **Tailwind CSS v4** (`@tailwindcss/vite`) | Memudahkan pembuatan desain responsif laptop/ponsel dengan kontras terkontrol antara halaman publik (dark + lime) dan dashboard (light). |
| Build Tool | **Vite 8** (`laravel-vite-plugin`) | Kompilasi aset CSS/JS cepat untuk mode pengembangan maupun produksi. |
| Pengujian | **PHPUnit 12** | Pengujian fitur end-to-end untuk alur pendaftaran, penolakan, otorisasi kepemilikan data, dan CRUD pengumuman. |

---

## 2. Prasyarat & Panduan Instalasi

### Prasyarat
- **PHP** >= 8.3 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- **Composer** >= 2.x
- **MySQL** >= 8.0 (atau MariaDB yang kompatibel)
- **Node.js** >= 20 & **npm**

### Langkah Instalasi dari Hasil Clone
1. **Masuk ke direktori proyek dan pasang dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan file konfigurasi `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan konfigurasi MySQL pada `.env` sesuai dengan server lokal Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gym_antigravity
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Buat database MySQL:**
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS gym_antigravity CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

4. **Jalankan migrasi dan seeder data demo:**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Kompilasi aset frontend dan jalankan server lokal:**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

### Menjalankan & Hosting dengan Docker
Repositori ini sudah dilengkapi `Dockerfile` (multi-stage: Node 22 untuk build Vite + PHP 8.4 Apache), `docker-compose.yml` (Aplikasi + MySQL 8.0), `docker/entrypoint.sh`, dan `.env.docker.example`.

1. **Siapkan environment Docker:**
   ```bash
   cp .env.docker.example .env
   ```
   *(Disarankan mengganti `APP_KEY`, `DB_PASSWORD`, dan `MYSQL_ROOT_PASSWORD` sebelum deploy ke server produksi).*

2. **Build dan jalankan container:**
   ```bash
   docker compose up -d --build
   ```
   Container akan otomatis menunggu MySQL siap, menjalankan `php artisan migrate --force`, mengisi data demo (`SEED_DEMO=true`), melakukan cache konfigurasi/route/view, lalu melayani aplikasi di `http://localhost:8080`.

3. **Hosting di PaaS (Railway, Render, Fly.io, Coolify, atau Cloud Run):**
   - Gunakan `Dockerfile` langsung sebagai target build.
   - Atur environment variable `APP_KEY`, `APP_URL`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` mengarah ke database MySQL managed Anda.
   - `entrypoint.sh` sudah mendukung variabel `PORT` dinamis dari platform hosting.

### Akun Demo (Data Fiktif)
Semua akun demo menggunakan kata sandi **`password123`**:
- **Admin:** `admin@apexfit.test`
- **Calon Member (Akun Menunggu):** `sinta.pending@apexfit.test` (tautan status: `/status-akun/demo-token-sinta-pending-01`)
- **Calon Member (Akun Disetujui, Siap Ajukan Member):** `budi.member@apexfit.test`
- **Member Aktif (Lunas & Aktif):** `nadia.aktif@apexfit.test`

---

## 3. Diagram Alur, ERD, dan Arti Status

### Diagram Alur Pendaftaran
```mermaid
flowchart TD
    A["Calon member mendaftar akun"] --> B{"Admin menyetujui akun?"}
    B -->|Ya| C["Login dan ajukan pendaftaran member"]
    B -->|Ditolak| X["Tampilkan status dan alasan penolakan"]
    C --> D{"Admin menyetujui pendaftaran member?"}
    D -->|Ya| E["Calon member mengirim konfirmasi pembayaran"]
    D -->|Ditolak| X
    E --> F{"Admin menyetujui pembayaran?"}
    F -->|Ya| G["Keanggotaan aktif"]
    F -->|Ditolak| H["Tampilkan alasan dan buka konfirmasi ulang"]
    H --> E
```

### Entity Relationship Diagram (ERD)
```mermaid
erDiagram
    USERS ||--o{ MEMBER_APPLICATIONS : "mengajukan"
    USERS ||--o{ PAYMENTS : "mengirim"
    USERS ||--o{ ANNOUNCEMENTS : "membuat"
    MEMBER_APPLICATIONS ||--o{ PAYMENTS : "memiliki"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        string role
        string account_status
        string status_token UK
        text rejection_reason
        timestamp verified_at
        bigint verified_by FK
    }

    MEMBER_APPLICATIONS {
        bigint id PK
        bigint user_id FK
        string package_name
        int package_price
        string phone
        date birth_date
        text address
        string emergency_contact
        string fitness_goal
        string status
        string membership_status
        timestamp membership_started_at
        timestamp membership_expires_at
        text rejection_reason
    }

    PAYMENTS {
        bigint id PK
        bigint member_application_id FK
        bigint user_id FK
        int amount
        string payment_method
        date payment_date
        string sender_name
        string proof_path
        text notes
        string status
        text rejection_reason
    }

    ANNOUNCEMENTS {
        bigint id PK
        bigint user_id FK
        string title
        string category
        text content
        boolean is_published
        timestamp published_at
    }
```

### Arti Status & Transisi
| Tabel & Kolom | Nilai Status | Diubah Oleh | Langkah Berikutnya |
| --- | --- | --- | --- |
| `users.account_status` | `pending` / `approved` / `rejected` | Admin (`AdminDashboardController`) | Jika `approved`, calon member dapat login. Jika `rejected`, alasan tampil di halaman `/status-akun/{token}` dan saat mencoba login. |
| `member_applications.status` | `pending` / `approved` / `rejected` | Admin (`AdminDashboardController`) | Jika `approved`, tahap pembayaran terbuka. Jika `rejected`, member dapat memperbaiki data dan mengajukan ulang. |
| `payments.status` | `pending` / `approved` / `rejected` | Admin (`AdminDashboardController`) | Jika `approved`, keanggotaan langsung diaktifkan. Jika `rejected`, form konfirmasi pembayaran dibuka kembali. |
| `member_applications.membership_status` | `inactive` / `active` | Sistem dalam `DB::transaction()` saat admin menyetujui pembayaran | Member mendapat kartu status **Keanggotaan Aktif** beserta tanggal berlaku. |

---

## 4. Contoh Terpandu Alur Utama (End-to-End)

1. **Daftar Akun (Calon Member)**
   - **Menu:** Halaman Publik (`/`) → klik tombol **Daftar Akun** (`/daftar`).
   - **Aksi:** Isi nama, email, nomor telepon, dan kata sandi, lalu kirim formulir.
   - **Hasil:** Sistem mengarahkan ke tautan acak `/status-akun/{token}` dengan status **Menunggu Persetujuan Admin**.
2. **Admin Menyetujui Akun (Admin)**
   - **Menu:** Login sebagai `admin@apexfit.test` → **Dashboard Admin** (`/admin/dashboard`) → bagian **1. Antrean Verifikasi Akun** → klik **Buka Detail**.
   - **Aksi:** Tinjau data lalu klik **Setujui Akun**.
   - **Hasil:** Status akun berubah menjadi **Akun Disetujui** dan halaman `/status-akun/{token}` menampilkan tombol **Lanjut ke Halaman Login**.
3. **Ajukan Pendaftaran Member (Calon Member)**
   - **Menu:** Login (`/login`) menggunakan akun yang sudah disetujui → **Dashboard Calon Member** (`/member/dashboard`) → panel **Pendaftaran Member Baru**.
   - **Aksi:** Pilih paket (`Bulanan`, `Triwulan`, atau `Tahunan`), isi kontak, tanggal lahir, alamat, kontak darurat, tujuan latihan, lalu klik **Kirim Pengajuan Pendaftaran Member**.
   - **Hasil:** Pelacak tahap 2 menampilkan status **Menunggu Verifikasi**.
4. **Admin Menyetujui Pengajuan Member (Admin)**
   - **Menu:** **Dashboard Admin** → **2. Antrean Pengajuan Pendaftaran Member** → klik **Buka Detail**.
   - **Aksi:** Periksa paket & data calon member lalu klik **Setujui Pengajuan**.
   - **Hasil:** Status pengajuan menjadi **Pengajuan Disetujui** dan tahap 3 (**Pembayaran**) terbuka di dashboard calon member.
5. **Kirim Konfirmasi Pembayaran (Calon Member)**
   - **Menu:** **Dashboard Calon Member** → panel **Pembayaran & Aktivasi Keanggotaan**.
   - **Aksi:** Pilih metode pembayaran, isi tanggal bayar, nama pengirim, dan unggah file bukti pembayaran (`JPG`, `PNG`, atau `PDF`), lalu klik **Kirim Konfirmasi Pembayaran**.
   - **Hasil:** Status pembayaran berubah menjadi **Menunggu Verifikasi Pembayaran**. Bukti bayar tersimpan di disk privat (`storage/app/private`).
6. **Admin Menerima Pembayaran & Member Aktif (Admin → Member)**
   - **Menu:** **Dashboard Admin** → **3. Antrean Konfirmasi Pembayaran** → klik **Buka Detail**.
   - **Aksi:** Periksa pratinjau bukti bayar lalu klik **Terima & Aktifkan Member**.
   - **Hasil:** Dalam satu transaksi database, status pembayaran menjadi **Pembayaran Diterima** dan status keanggotaan menjadi **Keanggotaan Aktif** lengkap dengan tanggal mulai dan berakhir.

---

## 5. Cabang Penolakan, Pengumuman, dan Pesan Galat

- **Cabang Penolakan:** Pada setiap halaman detail admin (Akun, Pengajuan Member, atau Pembayaran), kolom **Alasan Penolakan** wajib diisi sebelum menekan tombol **Tolak**. Jika dikosongkan, sistem menampilkan alert validasi.
- **Konfirmasi Ulang Pembayaran:** Jika pembayaran ditolak, dashboard calon member menampilkan kotak peringatan merah berisi alasan penolakan dari admin dan otomatis membuka kembali formulir **Kirim Konfirmasi Ulang Pembayaran**.
- **Pengelolaan Pengumuman (CRUD):** Admin dapat membuka menu **+ Buat Pengumuman**, **Ubah**, atau **Hapus** di bagian **4. Kelola Pengumuman** pada `/admin/dashboard`. Pengumuman yang berstatus *Dipublikasikan* tampil di halaman publik dan sidebar dashboard member.
- **Membaca Pesan Galat:**
  - *Gagal login karena akun belum disetujui / ditolak:* Muncul alert merah di `/login` beserta alasan penolakan dan tautan menuju `/status-akun/{token}`.
  - *Akses ditolak (`403 Forbidden`):* Muncul jika member mencoba membuka route `/admin/*` atau mengakses bukti pembayaran milik member lain (`/pembayaran/{id}/bukti`).

---

## 6. Pengujian & Lokasi Kode Penting

### Hasil Pengujian Otomatis
Pengujian dijalankan menggunakan `php artisan test` (`tests/Feature/GymMembershipFlowTest.php`) yang mencakup:
1. Halaman publik menampilkan CTA **Daftar Akun**, gambar fasilitas (`gym-hero.jpg`, `gym-facility.jpg`), dan video (`gym-tour.mp4`).
2. Alur lengkap pendaftaran akun → blokir login sebelum disetujui → persetujuan akun → pengajuan member → persetujuan pengajuan → unggah bukti bayar → aktivasi keanggotaan.
3. Cabang penolakan pembayaran (validasi alasan wajib) dan pengiriman ulang konfirmasi pembayaran oleh member.
4. Otorisasi peran (`member` ditolak `403` pada route `admin`) dan kepemilikan bukti pembayaran (`member` lain ditolak `403`).
5. CRUD pengumuman oleh admin.

### Lokasi File Utama (Untuk Penelusuran Tanya Jawab)
- **Rute:** [`routes/web.php`](routes/web.php)
- **Middleware Peran:** [`app/Http/Middleware/EnsureRole.php`](app/Http/Middleware/EnsureRole.php)
- **Controllers:**
  - [`app/Http/Controllers/PublicController.php`](app/Http/Controllers/PublicController.php)
  - [`app/Http/Controllers/AuthController.php`](app/Http/Controllers/AuthController.php)
  - [`app/Http/Controllers/MemberDashboardController.php`](app/Http/Controllers/MemberDashboardController.php)
  - [`app/Http/Controllers/PaymentProofController.php`](app/Http/Controllers/PaymentProofController.php)
  - [`app/Http/Controllers/AdminDashboardController.php`](app/Http/Controllers/AdminDashboardController.php)
  - [`app/Http/Controllers/AdminAnnouncementController.php`](app/Http/Controllers/AdminAnnouncementController.php)
- **Models:** [`app/Models/User.php`](app/Models/User.php), [`app/Models/MemberApplication.php`](app/Models/MemberApplication.php), [`app/Models/Payment.php`](app/Models/Payment.php), [`app/Models/Announcement.php`](app/Models/Announcement.php)
- **Views Utama:**
  - Publik & Auth: `resources/views/public/home.blade.php`, `resources/views/auth/register.blade.php`, `resources/views/auth/status.blade.php`, `resources/views/auth/login.blade.php`
  - Dashboard Member: `resources/views/member/dashboard.blade.php`
  - Dashboard & Detail Admin: `resources/views/admin/dashboard.blade.php`, `resources/views/admin/accounts/show.blade.php`, `resources/views/admin/applications/show.blade.php`, `resources/views/admin/payments/show.blade.php`, `resources/views/admin/announcements/{create,edit}.blade.php`
- **Migrasi & Seeder:** `database/migrations/2026_11_28_000001..000004_*.php`, `database/seeders/DatabaseSeeder.php`
