# Nexa Digital Studio

Website company profile untuk Nexa Digital Studio, sebuah perusahaan jasa teknologi fiktif.
Proyek ini dibuat sebagai portofolio penggunaan PHP Native, MySQL, dan Tailwind CSS.

Aplikasi sudah berfungsi penuh: pengunjung membaca konten dari database dan mengirim pesan
melalui formulir kontak, sedangkan administrator mengelola layanan, portofolio, FAQ, dan pesan
melalui panel admin yang dilindungi login.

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

## Persyaratan Lingkungan

- PHP 8.0 atau lebih baru dengan ekstensi `pdo_mysql`, `fileinfo`, dan `session`.
- MySQL 8.0+ atau MariaDB yang kompatibel pada port 3306.
- Node.js 18 atau lebih baru dan npm untuk build Tailwind CSS.
- Git Bash, Terminal, atau Command Prompt.

Untuk XAMPP di Windows: nyalakan modul **MySQL** dan letakkan `mysql.exe` pada `C:\xampp\mysql\bin`.
Server produksi tidak perlu Node.js karena file CSS hasil build sudah tersedia di `public/assets/css/app.css`.

## 1. Memasang Dependency dan Build CSS

```bash
npm install
npm run build:css
```

Selama pengembangan, jalankan `npm run watch:css` agar CSS dibangun ulang ketika file PHP berubah.

## 2. Membuat Database

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

Dengan XAMPP tanpa password root:

```bash
C:/xampp/mysql/bin/mysql.exe -u root < database/schema.sql
C:/xampp/mysql/bin/mysql.exe -u root < database/seed.sql
```

Schema membuat database `nexa_digital_studio` dengan tabel `admins`, `services`,
`portfolio_projects`, `faqs`, dan `contact_messages`. Seed berisi data awal layanan,
portofolio, FAQ, dan pesan kontak.

## 3. Mengatur Konfigurasi Database

```bash
cp .env.example .env
```

Isi yang perlu disesuaikan:

```dotenv
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_NAME="nexa_digital_studio"
DB_USER="root"
DB_PASSWORD=""
```

File `.env` tidak ikut repository.

## 4. Membuat Akun Admin

```bash
php scripts/create_admin.php --name="Admin Name" --email="admin@example.com"
```

Script membuat password acak, menampilkannya satu kali, dan menyimpan hash `password_hash()`.
Untuk memilih password sendiri (minimal 12 karakter), tambahkan `--password="..."`.

Tidak ada registrasi admin publik. Akun hanya dibuat melalui script ini.

## 5. Menjalankan Website

```bash
php -S 127.0.0.1:8000 -t public
```

Buka `http://127.0.0.1:8000` untuk situs publik dan `http://127.0.0.1:8000/admin/login.php`
untuk masuk ke panel admin dengan akun dari langkah 4.

Alternatif: `npm run serve`.

Dengan XAMPP, arahkan document root virtual host ke folder `public`, bukan ke akar project.

## 6. Halaman Publik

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

## 7. Halaman Admin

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

## 8. Upload Gambar

- Field: gambar layanan (`services.image_path`) dan thumbnail portofolio (`portfolio_projects.thumbnail_path`).
- Format: JPG, PNG, atau WebP. Ukuran maksimal 2 MB.
- File disimpan di `storage/uploads/`, di luar document root.
- Nama file dibuat acak dan tidak memakai nama asli.
- Tipe file diperiksa dengan `finfo` dan `getimagesize`.
- File disajikan melalui `public/media.php` dengan tipe MIME yang sudah diperiksa.
- Gambar lama dihapus hanya setelah gambar baru dan data berhasil disimpan.
- Saat data dihapus, file gambar terkait ikut dihapus.

Folder `storage/uploads/` harus dapat ditulis oleh user PHP. Saat ini folder tersebut diisi otomatis.

## 9. Menguji Aplikasi

### Regression database

```bash
php tests/database_test.php
```

Script memeriksa database, tabel, kunci, relasi, seed, hash admin, koneksi PDO,
prepared statement, dan operasi data. Hasil `PASS`/`FAIL` ditampilkan per pemeriksaan.

### Pengujian HTTP

Jalankan server terlebih dahulu, lalu:

```bash
NEXA_ADMIN_EMAIL="admin@example.com" \
NEXA_ADMIN_PASSWORD="..." \
bash tests/http_test.sh
```

Dengan XAMPP di Windows, tambahkan `MYSQL_BIN` dan argumen MySQL:

```bash
NEXA_ADMIN_EMAIL="admin@example.com" \
NEXA_ADMIN_PASSWORD="..." \
MYSQL_BIN="C:/xampp/mysql/bin/mysql.exe" \
MYSQL_ARGS="-u root" \
bash tests/http_test.sh
```

Script memakai database yang sama dengan aplikasi. Script membuat data uji dengan
awalan unik, lalu menghapusnya di akhir. Yang diperiksa:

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

## 10. Keamanan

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

## Catatan Konten

Seluruh nama perusahaan, proyek, pesan, dan data kontak adalah contoh untuk portofolio.
Proyek portofolio diberi label konsep atau demo, bukan pekerjaan klien nyata.
