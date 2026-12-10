# Nexa Digital Studio

Website company profile untuk Nexa Digital Studio, sebuah perusahaan jasa teknologi fiktif.
Proyek ini dibuat sebagai portofolio penggunaan PHP Native, MySQL, dan Tailwind CSS.

Aplikasi sudah berfungsi penuh: pengunjung membaca konten dari database dan mengirim pesan
melalui formulir kontak, sedangkan administrator mengelola layanan, portofolio, FAQ, dan pesan
melalui panel admin yang dilindungi login.

## Fitur Utama

- Halaman publik: beranda, tentang, layanan, portofolio, detail portofolio, FAQ, dan kontak.
- Panel admin dengan login, logout, dan proteksi session.
- CRUD layanan, portofolio, dan FAQ dengan search, filter status, dan pagination.
- Inbox pesan kontak: daftar, detail, ubah status, hapus, dan search.
- Upload gambar layanan dan thumbnail portofolio (JPG, PNG, WebP, maksimal 2 MB).
- Formulir kontak dengan validasi server-side dan notifikasi sukses.
- Proteksi CSRF pada semua operasi mutasi, escape output, dan prepared statement.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP Native 8.0+ (template rendering, session, PDO) |
| Database | MySQL 8.0+ atau MariaDB 10.4+ |
| Akses database | PDO dengan prepared statements |
| Styling | Tailwind CSS 3 (dikompilasi menjadi file statis) |
| Interaksi | Vanilla JavaScript |
| Build CSS | Node.js dan npm |

## Arsitektur

Alur satu permintaan halaman:

1. Halaman di `public/` memuat `app/bootstrap.php`.
2. Bootstrap membaca `.env`, mendaftarkan autoloader, memuat helper, dan memulai session.
3. Halaman memanggil repository untuk membaca atau menulis data.
4. Repository menjalankan prepared statement melalui `Database::connection()`.
5. Halaman memakai komponen di `app/views/` untuk menampilkan HTML.

Lapisan kode:

| Lapisan | Lokasi | Tanggung jawab |
|---|---|---|
| Core | `app/Core/` | Koneksi PDO, pembaca `.env`, session dan login, CSRF, upload gambar |
| Repository | `app/Repositories/` | Query database untuk setiap tabel |
| Support | `app/Support/` | Helper tampilan dan validasi input |
| View | `app/views/` | Layout dan komponen HTML |
| Halaman | `public/` | Pengendali permintaan dan tampilan halaman |
| Aset | `public/assets/` | CSS hasil build, JavaScript, gambar statis |

## Struktur Folder

```text
nexa_digital_studio/
├── app/
│   ├── Core/
│   │   ├── Auth.php              session, login, logout, proteksi halaman admin
│   │   ├── Csrf.php              token CSRF
│   │   ├── Database.php          koneksi PDO yang dapat dipakai ulang
│   │   ├── Env.php               pembaca file .env
│   │   └── ImageUpload.php       validasi dan penyimpanan gambar
│   ├── Repositories/
│   │   ├── AdminRepository.php
│   │   ├── FaqRepository.php
│   │   ├── MessageRepository.php
│   │   ├── PortfolioRepository.php
│   │   └── ServiceRepository.php
│   ├── Support/
│   │   ├── helpers.php           escape, redirect, flash, pagination, URL gambar
│   │   └── validation.php        validasi input server-side
│   ├── views/
│   │   ├── components/           komponen UI yang dipakai berulang
│   │   └── layouts/              header dan footer publik serta admin
│   └── bootstrap.php
├── config/
│   ├── app.php
│   ├── database.php
│   └── site.php                  identitas dan kontak perusahaan
├── database/
│   ├── schema.sql
│   └── seed.sql
├── public/
│   ├── index.php                 beranda
│   ├── about.php
│   ├── services.php
│   ├── portfolio.php
│   ├── portfolio-detail.php
│   ├── faq.php
│   ├── contact.php
│   ├── media.php                 penyaji gambar hasil upload
│   ├── admin/
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── index.php             dashboard
│   │   ├── services.php
│   │   ├── service-form.php
│   │   ├── portfolio.php
│   │   ├── portfolio-form.php
│   │   ├── faq.php
│   │   ├── faq-form.php
│   │   ├── messages.php
│   │   └── message-detail.php
│   └── assets/
│       ├── css/app.css           hasil build Tailwind
│       ├── js/ui.js              interaksi bersama
│       ├── js/main.js            navigasi seluler
│       ├── js/admin.js           sidebar dan pratinjau gambar
│       └── images/
├── resources/css/input.css
├── scripts/create_admin.php
├── storage/
│   ├── logs/
│   └── uploads/                  gambar layanan dan portofolio
├── tests/
│   ├── database_test.php
│   └── http_test.sh
├── package.json
├── tailwind.config.js
├── .env.example
├── .gitignore
└── README.md
```

## Persyaratan Sistem

- PHP 8.0 atau lebih baru dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, dan `session`.
- MySQL 8.0+ atau MariaDB 10.4+ pada port 3306.
- Node.js 18 atau lebih baru dan npm, hanya untuk build Tailwind CSS.
- Git Bash atau terminal lain yang mendukung `bash` untuk menjalankan `tests/http_test.sh`.

Server produksi tidak perlu Node.js karena file CSS hasil build sudah tersedia di
`public/assets/css/app.css`.

Cek versi dan ekstensi PHP:

```bash
php -v
php -m
```

## Instalasi dengan Laragon (disarankan)

Contoh lokasi proyek: `C:\laragon\www\nexa_digital_studio`.
Jika Laragon dipasang di drive lain, ganti `C:\laragon` dengan lokasi Laragon Anda,
misalnya `D:\laragon\www\nexa_digital_studio`.

1. Instal dan buka **Laragon**.
2. Klik **Start All** agar Apache dan MySQL/MariaDB berjalan.
3. Salin folder proyek ke `C:\laragon\www\nexa_digital_studio`.
4. Buat database `nexa_digital_studio`:

   ```bash
   C:/laragon/bin/mysql/mysql-8.4.3-winx64/bin/mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS nexa_digital_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   ```

   Atau buka **Database** pada menu Laragon dan buat database dengan nama yang sama.

5. Impor schema dan seed:

   ```bash
   C:/laragon/bin/mysql/mysql-8.4.3-winx64/bin/mysql.exe -u root < database/schema.sql
   C:/laragon/bin/mysql/mysql-8.4.3-winx64/bin/mysql.exe -u root < database/seed.sql
   ```

6. Salin `.env.example` menjadi `.env`, lalu sesuaikan nilainya (lihat bagian Konfigurasi `.env`).
7. Pastikan ekstensi PHP tersedia. Laragon menyertakan `pdo_mysql`, `fileinfo`, `mbstring`,
   dan `session` secara default. Cek dengan `php -m`.
8. Buat akun admin (lihat bagian Membuat Akun Admin).
9. Jalankan aplikasi dengan salah satu metode di bawah.
10. Jalankan pengujian (lihat bagian Pengujian).

Jika perintah `php` atau `mysql` tidak dikenali, pakai path lengkap dari folder Laragon,
misalnya `C:/laragon/bin/php/php-8.3.37-Win32-vs16-x64/php.exe`. Nama folder versi dapat berbeda.

### Metode A: Laragon Virtual Host

Document root harus menunjuk ke folder `public/`, bukan ke akar proyek. Dengan begitu `.env`,
`app/`, dan `storage/` tetap di luar dokumen web.

Laragon membuat virtual host otomatis untuk folder di `www` dengan domain `*.test`.
Agar akar dokumen berada di `public/`, tambahkan konfigurasi sendiri:

1. Buat file `C:\laragon\etc\apache2\sites-enabled\nexa.test.conf`:

   ```apache
   <VirtualHost *:80>
       DocumentRoot "C:/laragon/www/nexa_digital_studio/public"
       ServerName nexa.test
       <Directory "C:/laragon/www/nexa_digital_studio/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

2. Klik kanan ikon Laragon, pilih **Apache**, lalu **Reload**.
3. Buka `http://nexa.test`. Panel admin ada di `http://nexa.test/admin/login.php`.

Bila nama host tidak terbuka, tambahkan baris `127.0.0.1 nexa.test` pada
`C:\Windows\System32\drivers\etc\hosts`, atau pilih **Laragon > Menu > Hosts > Add**.

### Metode B: PHP Built-in Server

```bash
php -S 127.0.0.1:8000 -t public
```

Buka `http://127.0.0.1:8000` untuk situs publik dan
`http://127.0.0.1:8000/admin/login.php` untuk panel admin.

Alternatif: `npm run serve`.

### Catatan port 3306

MySQL memakai port 3306. Jika XAMPP dan Laragon sama-sama terpasang, hanya satu server
yang dapat memakai port itu. Hentikan MySQL pada salah satu aplikasi sebelum menyalakan
yang lain, atau ubah `DB_PORT` di `.env` sesuai port server yang dipakai. Aplikasi tidak
mengubah konfigurasi sistem secara otomatis.

## Instalasi dengan XAMPP (alternatif)

1. Jalankan **XAMPP Control Panel**, nyalakan **Apache** dan **MySQL**.
2. Salin proyek ke `C:\xampp\htdocs\nexa_digital_studio`.
3. Impor database dengan `C:\xampp\mysql\bin\mysql.exe`:

   ```bash
   C:/xampp/mysql/bin/mysql.exe -u root < database/schema.sql
   C:/xampp/mysql/bin/mysql.exe -u root < database/seed.sql
   ```

4. Salin `.env.example` menjadi `.env` dan sesuaikan nilainya.
5. Buat akun admin dengan `php scripts/create_admin.php` (lihat bagian berikut).
6. Jalankan aplikasi dengan PHP built-in server, atau buat virtual host XAMPP dengan
   document root ke folder `public/`:

   ```apache
   <VirtualHost *:80>
       DocumentRoot "C:/xampp/htdocs/nexa_digital_studio/public"
       ServerName nexa.local
       <Directory "C:/xampp/htdocs/nexa_digital_studio/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

   Jangan mengarahkan document root ke akar proyek, karena `.env` dan `storage/` akan
   dapat diakses langsung dari browser.

## Konfigurasi `.env`

```bash
cp .env.example .env
```

Isi yang perlu disesuaikan:

```dotenv
APP_NAME="Nexa Digital Studio"
APP_TIMEZONE="UTC"

DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_NAME="nexa_digital_studio"
DB_USER="root"
DB_PASSWORD=""
```

- `.env` tidak ikut repository dan sudah tercantum di `.gitignore`.
- `.env.example` hanya berisi placeholder, bukan kredensial asli.
- Jangan menulis kredensial asli ke file yang masuk Git.

## Database Setup

Schema membuat database `nexa_digital_studio` dengan tabel `admins`, `services`,
`portfolio_projects`, `faqs`, dan `contact_messages`. Seed berisi data awal layanan,
portofolio, FAQ, dan pesan kontak.

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

## Membuat Akun Admin

```bash
php scripts/create_admin.php --name="Admin Name" --email="admin@example.com"
```

Script membuat password acak, menampilkannya satu kali, dan menyimpan hash `password_hash()`.
Untuk memilih password sendiri (minimal 12 karakter), tambahkan `--password="..."`.

Tidak ada registrasi admin publik. Akun hanya dibuat melalui script ini.
Jangan menulis password admin asli di README, tiket, atau pesan.

## Menjalankan Aplikasi

| Metode | Perintah | URL |
|---|---|---|
| Laragon virtual host | Reload Apache setelah menambah vhost | `http://nexa.test` |
| PHP built-in server | `php -S 127.0.0.1:8000 -t public` | `http://127.0.0.1:8000` |
| npm | `npm run serve` | `http://127.0.0.1:8000` |

## Build CSS

```bash
npm install
npm run build:css
```

Selama pengembangan, jalankan `npm run watch:css` agar CSS dibangun ulang ketika file PHP berubah.

## Halaman Publik

| Halaman | File | Sumber data |
|---|---|---|
| Homepage | `public/index.php` | Layanan unggulan, proyek unggulan, dan FAQ preview dari database |
| About | `public/about.php` | Konten statis company profile |
| Services | `public/services.php` | Layanan berstatus published |
| Portfolio | `public/portfolio.php` | Proyek berstatus published dengan pagination 6 per halaman |
| Portfolio detail | `public/portfolio-detail.php?slug=...` | Detail proyek published, 404 bila slug tidak ada |
| FAQ | `public/faq.php` | FAQ published, diurutkan `sort_order` |
| Contact | `public/contact.php` | Formulir menyimpan pesan ke database |

Konten statis seperti cerita perusahaan dan nilai kerja tetap berada di file halaman.

## Halaman Admin

Semua halaman admin memeriksa session login. Permintaan tanpa session dialihkan ke `login.php`.

| Halaman | File | Fitur |
|---|---|---|
| Login | `public/admin/login.php` | Validasi, pesan error, redirect setelah login |
| Logout | `public/admin/logout.php` | POST dengan CSRF |
| Dashboard | `public/admin/index.php` | Statistik konten dan lima pesan terbaru |
| Layanan | `services.php`, `service-form.php` | CRUD, search, filter status, pagination, upload gambar |
| Portofolio | `portfolio.php`, `portfolio-form.php` | CRUD, search, filter status dan layanan, pagination, upload thumbnail |
| FAQ | `faq.php`, `faq-form.php` | CRUD, search, filter status, pagination |
| Pesan | `messages.php`, `message-detail.php` | Inbox, search, filter status, detail, ubah status, hapus |

Slug layanan dan proyek dibuat otomatis dari judul bila dikosongkan. Slug duplikat diberi akhiran angka.

## Lokasi Penyimpanan Upload

- Field: gambar layanan (`services.image_path`) dan thumbnail portofolio (`portfolio_projects.thumbnail_path`).
- File disimpan di `storage/uploads/`, di luar document root.
- Format: JPG, PNG, atau WebP. Ukuran maksimal 2 MB.
- Nama file dibuat acak dan tidak memakai nama asli.
- Tipe file diperiksa dengan `finfo` dan `getimagesize`.
- File disajikan melalui `public/media.php` dengan tipe MIME yang sudah diperiksa.
- Gambar lama dihapus hanya setelah gambar baru dan data berhasil disimpan.
- Saat data dihapus, file gambar terkait ikut dihapus.

Folder `storage/uploads/` harus dapat ditulis oleh user PHP. Saat ini folder tersebut diisi otomatis.

## Pengujian

Semua pengujian memakai database dan `.env` yang sama dengan aplikasi. Hentikan server
sebelum menjalankan pengujian database bila Anda ingin mengubah data secara manual.

### Regression database

```bash
php tests/database_test.php
```

Script memeriksa database, tabel, kunci, relasi, seed, hash admin, koneksi PDO,
prepared statement, dan operasi data. Hasil `PASS`/`FAIL` ditampilkan per pemeriksaan.

### Pengujian HTTP

Jalankan server lebih dulu, lalu:

```bash
NEXA_ADMIN_EMAIL="admin@example.com" \
NEXA_ADMIN_PASSWORD="..." \
bash tests/http_test.sh
```

Dengan Laragon di Windows:

```bash
NEXA_ADMIN_EMAIL="admin@example.com" \
NEXA_ADMIN_PASSWORD="..." \
MYSQL_BIN="C:/laragon/bin/mysql/mysql-8.4.3-winx64/bin/mysql.exe" \
MYSQL_ARGS="-u root" \
bash tests/http_test.sh
```

Dengan XAMPP:

```bash
NEXA_ADMIN_EMAIL="admin@example.com" \
NEXA_ADMIN_PASSWORD="..." \
MYSQL_BIN="C:/xampp/mysql/bin/mysql.exe" \
MYSQL_ARGS="-u root" \
bash tests/http_test.sh
```

Gunakan `BASE_URL` bila server berjalan di alamat lain, misalnya
`BASE_URL="http://nexa.test" bash tests/http_test.sh`.

Script membuat data uji dengan awalan unik (`test-service-<stamp>`, `test-project-<stamp>`,
`xss-test-<stamp>`, dan email `http.test.<stamp>@example.com`). Yang diperiksa:

- login benar, password salah, email tidak terdaftar;
- akses dashboard tanpa login dan setelah logout;
- CSRF pada operasi mutasi;
- CRUD layanan, portofolio, dan FAQ;
- slug unik dan akhiran duplikat;
- search dan filter status;
- upload gambar valid, file tidak valid, dan penyajian gambar;
- formulir kontak valid, tidak valid, dan kosong;
- ubah status dan hapus pesan;
- escape XSS dan pencarian yang aman dari SQL injection.

Cleanup berjalan lewat `trap` pada `EXIT`, `INT`, dan `TERM`, jadi tetap dijalankan bila
pengujian gagal atau dihentikan dengan Ctrl+C. Cleanup menghapus:

- baris layanan, portofolio, FAQ, dan pesan kontak milik run tersebut;
- file gambar hasil upload layanan dan thumbnail portofolio;
- file upload valid dan tidak valid di folder temporary;
- cookie dan file temporary.

Cleanup tidak memakai `TRUNCATE` dan tidak menghapus data seed atau data pengguna lain,
karena semua penghapusan memakai identifier unik run tersebut.

### Static check

```bash
find . -name "*.php" -not -path "./node_modules/*" -not -path "./vendor/*" -print0 | xargs -0 -n1 php -l
find public/assets/js -name "*.js" -print0 | xargs -0 -n1 node --check
npm run build:css
```

## Keamanan dan Deployment

- Semua query memakai prepared statement native PDO.
- Semua operasi mutasi memakai token CSRF dari session.
- Output ditampilkan dengan `htmlspecialchars()` melalui helper `e()`.
- Validasi input dijalankan di server, bukan hanya di browser.
- Password admin disimpan sebagai hash `password_hash()` dan diperiksa dengan `password_verify()`.
- Session memakai cookie HttpOnly, SameSite=Lax, dan Secure saat HTTPS.
- Session ID diperbarui setelah login; session dihapus saat logout.
- Halaman admin memeriksa autentikasi di awal setiap permintaan.
- Upload dibatasi tipe, ukuran, dan nama file; file tidak dapat dieksekusi sebagai PHP.
- Pesan error tidak menampilkan kredensial atau detail database.

Sebelum deployment:

1. Buat `.env` baru di server dengan kredensial produksi. Jangan pakai `.env` pengembangan.
2. Set `APP_TIMEZONE` sesuai zona waktu server.
3. Arahkan document root ke `public/`. Jangan letakkan `.env` atau `storage/` di dalam document root.
4. Aktifkan HTTPS agar cookie session memakai atribut `Secure`.
5. Buat akun admin baru dengan password kuat, lalu hapus akun pengujian.
6. Pastikan `storage/uploads/` dapat ditulis oleh user PHP dan tidak dapat dieksekusi.
7. Jalankan `npm run build:css` agar CSS produksi terbaru.
8. Jangan menyalakan `display_errors` di produksi. Kirim error ke log server.
9. Rotasi kredensial yang pernah masuk repository. Menghapus file terbaru tidak
   menghapus nilai dari Git history.

## Catatan Konten

Seluruh nama perusahaan, proyek, pesan, dan data kontak adalah contoh untuk portofolio.
Proyek portofolio diberi label konsep atau demo, bukan pekerjaan klien nyata.
