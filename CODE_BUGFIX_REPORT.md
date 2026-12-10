# Code Bugfix Report — Nexa Digital Studio

Tanggal audit: 10 Desember 2026
Commit awal: `ac9e461` (branch `main`)
Lingkungan: Laragon PHP 8.3.37, MySQL 8.4.3, Chrome headless (CDP), Windows.

## 1. Executive Summary

Audit kode menyeluruh sudah dilakukan pada 54 file PHP, 3 file JavaScript, dan konfigurasi build. Lima belas bug terbukti ditemukan dan diperbaiki. Seluruh simbol logo Nexa sekarang memakai satu file, `public/assets/images/favicon.png`, dan MIME type favicon sudah benar.

Hasil pengujian setelah perbaikan:

- Database test: 12/12 PASS (sebelumnya 10; dua check baru untuk password dan pola pencarian).
- HTTP test: 78/78 PASS, dijalankan dua kali berturut-turut (sebelumnya 57).
- Browser audit: 476/476 PASS pada 17 halaman × 3 viewport, termasuk interaksi yang sebelumnya belum diuji.
- PHP lint, `node --check`, dan Tailwind build: PASS.
- Database dan folder upload kembali bersih: seed 5 layanan / 4 proyek / 6 FAQ / 4 pesan, hanya satu akun admin `admin@example.com`, `storage/uploads` hanya berisi `.gitkeep`.

Catatan penting: pengujian memakai PHP built-in server. Virtual host Apache Laragon tetap **NOT VERIFIED** karena Apache tidak berjalan pada audit ini.

## 2. Bug Findings

### Bug yang terbukti dan sudah diperbaiki

| Bug | Severity | File | Penyebab | Status |
|---|---|---|---|---|
| Password login di-`trim()`, sehingga password valid dengan spasi di awal/akhir tidak bisa dipakai | High | `public/admin/login.php`, `app/Support/helpers.php` | Login memakai `post_string()` yang melakukan `trim()` sebelum `password_verify()` | Fixed |
| Input urutan bukan angka disimpan diam-diam sebagai `0` | Medium | `app/Support/validation.php` | Validator menerima hasil cast `(int)`, sehingga `"abc"` menjadi `0` tanpa error | Fixed |
| Pencarian memperlakukan `%` dan `_` sebagai wildcard SQL | Medium | 4 repository | Pola `LIKE` dibentuk dari input mentah | Fixed |
| Relasi layanan proyek terhapus diam-diam saat edit jika layanannya berstatus draft | Medium | `public/admin/portfolio-form.php` | Dropdown hanya memuat layanan published, nilai lama tidak punya opsi | Fixed |
| Filter layanan di daftar portofolio tidak memuat layanan draft | Low | `public/admin/portfolio.php`, `ServiceRepository` | Filter memakai `allPublished()` | Fixed |
| Logo Nexa masih memakai SVG huruf N, bukan aset brand | Medium | `app/views/components/brand.php` | Komponen brand memakai inline SVG | Fixed |
| Favicon PNG dideklarasikan sebagai `image/svg+xml` | Low | 3 file header/login | MIME type salah | Fixed |
| Atribut `class` ganda pada field subject dan message halaman kontak | Low | `public/contact.php` | Dua atribut `class` pada satu `div`; browser hanya membaca yang pertama, sehingga `field-invalid` tidak pernah aktif | Fixed |
| Fokus modal masuk ke input CSRF tersembunyi dan tidak kembali ke tombol pemicu | Low | `public/assets/js/ui.js` | Selector fokus menyertakan `input` hidden; tidak ada penyimpanan trigger | Fixed |
| Preview gambar meninggalkan object URL (memory leak) dan tidak kembali ke gambar lama saat input dikosongkan | Low | `public/assets/js/admin.js` | `URL.createObjectURL()` tidak pernah di-revoke; tidak ada penanganan file kosong | Fixed |
| Sidebar admin tanpa `aria-expanded` dan tidak bisa ditutup dengan Escape | Low | `public/assets/js/admin.js`, `admin-header.php` | Status aksesibilitas tidak pernah diperbarui | Fixed |
| Dropdown tertutup saat pengguna berinteraksi di dalam panel; Escape tidak menutup | Low | `public/assets/js/ui.js` | Klik di panel merambat ke `document` | Fixed |
| Pesan sukses logout tidak pernah tampil | Low | `app/Core/Auth.php`, `public/admin/login.php` | Flash ditulis setelah `session_destroy()`; halaman login tidak punya slot pesan sukses | Fixed |
| Email panjang pada tabel dashboard/messages menimpa kolom berikutnya | Low | `public/admin/index.php`, `public/admin/messages.php` | Sel tanpa `truncate` dan tanpa batas lebar | Fixed |
| Tautan pagination dirender tanpa escape | Low | `app/views/components/pagination.php` | Output langsung tanpa `e()` | Fixed |

### Risiko yang diperiksa tetapi tidak terbukti sebagai bug

- SQL injection pada seluruh query: semua memakai prepared statement; input pencarian `' OR 1=1 --` tidak mengubah hasil.
- XSS tersimpan pada judul layanan: output sudah di-escape di halaman publik dan admin.
- CSRF: semua operasi POST (login, logout, create, update, delete, ubah status, kirim pesan) memakai token; token kosong atau salah ditolak 419.
- Upload file: MIME dibaca dari isi file, file palsu ditolak, nama file acak, path traversal ditolak `media.php`.
- Session fixation: `session_regenerate_id(true)` saat login; dashboard menolak tamu setelah logout.
- Pagination: halaman negatif, bukan angka, dan melebihi halaman terakhir tidak menghasilkan error.
- Dimensi gambar sangat besar: belum terbukti dieksploitasi, tetapi batas 8000 × 8000 piksel ditambahkan sebagai pengerasan.

## 3. Bug Fixes

1. **Password tidak lagi di-trim.** Helper baru `post_raw()` membaca nilai POST apa adanya. `post_string()` tetap dipakai untuk teks biasa (email, judul, dan lainnya) agar normalisasi tidak berubah. Hash dan `password_verify()` tidak diubah.
2. **Validasi urutan.** `validate_sort_order()` sekarang menerima string maupun integer. Nilai non-numerik atau di luar 0–999 ditolak dengan pesan yang sudah ada, bukan diubah menjadi `0`.
3. **Pencarian literal.** Helper `like_pattern()` meng-escape `!`, `%`, dan `_`, dan setiap query memakai `LIKE ... ESCAPE '!'`. Pencarian `%` atau `_` sekarang tidak lagi mencocokkan semua baris.
4. **Relasi layanan proyek.** Dropdown menyertakan layanan yang sedang terpasang walaupun statusnya draft, dengan label `(draft)`. Menyimpan form tidak lagi menghapus relasi.
5. **Filter portofolio.** `ServiceRepository::all()` ditambahkan dan dipakai khusus untuk filter, sehingga semua layanan yang dipakai data bisa dipilih.
6. **Logo.** Komponen `brand.php` memakai `<img>` dengan `favicon.png`, `object-contain`, `alt="Logo Nexa Digital Studio"`, ukuran tetap 36 × 36 di dalam kotak 40 × 40. Prefix path dihitung dari `SCRIPT_NAME`, sehingga halaman publik dan `public/admin/` memakai path yang benar.
7. **Favicon.** Ketiga header memakai `type="image/png"`.
8. **Kontak.** Dua atribut `class` digabung menjadi satu.
9. **Modal.** Fokus diarahkan ke kontrol yang terlihat (`input:not([type="hidden"])`), Tab/Shift+Tab dibatasi di dalam modal, dan fokus kembali ke tombol pemicu saat modal ditutup.
10. **Preview gambar.** Object URL lama di-revoke sebelum membuat yang baru, input kosong atau file non-gambar mengembalikan gambar tersimpan, dan URL dilepas saat halaman ditinggalkan.
11. **Sidebar admin.** `aria-expanded` mengikuti kondisi sebenarnya, backdrop menutup sidebar, dan Escape menutup sidebar pada mobile.
12. **Dropdown.** Klik di dalam panel tidak menutup panel; Escape menutup dan mengembalikan fokus ke tombol.
13. **Logout.** `Auth::logout()` mengosongkan session dan mengganti session ID tanpa `session_destroy()`, sehingga flash bisa ditampilkan. Halaman login sekarang menampilkan pesan sukses.
14. **Tabel pesan.** Nama dan email di-truncate dengan batas lebar, sehingga tidak menimpa kolom subjek.
15. **Pagination.** Semua href di-escape.

## 4. Global Logo Replacement

- **File logo:** `public/assets/images/favicon.png` (PNG 800 × 800, RGBA, latar transparan). File tidak diubah.
- **Lokasi yang diganti:**
  - Navbar publik (desktop dan mobile) melalui `app/views/components/brand.php`.
  - Footer publik melalui komponen yang sama.
  - Sidebar admin melalui `admin-header.php`.
  - Halaman login admin, panel kiri desktop dan blok mobile.
- **File yang diubah:** `app/views/components/brand.php`, `app/views/layouts/public-header.php`, `app/views/layouts/admin-header.php`, `public/admin/login.php`.
- **Cara memastikan tidak ada logo lama:** pencarian global `<svg`, `Nexa`, `logo`, `favicon`, dan path SVG lama `M6 18V6l12 12V6`. Hasilnya hanya `app/views/components/icon.php` (ikon navigasi), `placeholder.svg`, dan tidak ada lagi SVG logo Nexa. Browser audit juga memeriksa string SVG lama pada setiap halaman.
- **Hasil favicon:** setiap halaman memuat `favicon.png` dengan status 200 dan `Content-Type: image/png`, baik di halaman publik, admin, maupun login. Tidak ada request 404.
- **Catatan visual:** `favicon.png` adalah lockup lengkap (simbol N + tulisan NEXA + DIGITAL STUDIO). Karena dipakai utuh dengan `object-contain` pada kotak 40 px, tulisan di dalam gambar tampil sangat kecil. Teks brand di sampingnya tetap `Nexa` dan `Digital Studio` sesuai permintaan.

## 5. Test Results

| Pengujian | Hasil | Keterangan |
|---|---|---|
| PHP lint (54 file) | PASS | Semua file lolos `php -l` |
| `node --check` (3 file JS) | PASS | `ui.js`, `main.js`, `admin.js` |
| Tailwind production build | PASS | CSS berubah hanya karena utility baru (`ring-white/15`, `ring-navy-100`, `max-w-[190px]`, `max-w-[220px]`) |
| Database test | PASS | 12/12, termasuk dua check baru |
| HTTP test | PASS | 78/78, dua kali berturut-turut, tanpa check gagal |
| Browser audit | PASS | 476/476, 56 screenshot |
| Login dan session | PASS | Password benar/salah, email tak terdaftar, password berspasi, session ID berubah, dashboard diblokir setelah logout |
| CSRF | PASS | Mutasi tanpa token ditolak 419 |
| CRUD services, portfolio, FAQ | PASS | Create, update, delete, slug duplikat, upload, hapus gambar |
| Contact form dan inbox | PASS | Simpan, notifikasi sukses, status, hapus |
| Search, filter, pagination | PASS | Termasuk `%`, `_`, kutip, halaman negatif, halaman melebihi batas |
| Upload keamanan | PASS | File palsu ditolak, nama acak, path traversal 404 |
| Data cleanup | PASS | Seed utuh, tidak ada baris atau file uji tersisa |
| Virtual host Apache Laragon | NOT VERIFIED | Apache tidak berjalan; pengujian memakai `php -S 127.0.0.1` |
| Deployment | NOT VERIFIED | Tidak dilakukan sesuai instruksi |

## 6. Responsive Audit

- **Mobile 390 × 844:** navbar dan footer memakai logo yang sama (36 × 36), menu mobile membuka dan menutup dengan `aria-expanded` benar, sidebar admin terbuka dengan backdrop dan tertutup dengan Escape, tidak ada horizontal overflow.
- **Tablet 768 × 1024:** seluruh halaman publik dan admin tampil tanpa overflow; tabel admin tetap bisa digulir horizontal di dalam kontainernya.
- **Desktop 1440 × 900:** navbar, footer, sidebar, dan halaman login menampilkan logo yang sama; modal, dropdown, pencarian, filter, pagination, preview gambar, dan perubahan status pesan berjalan tanpa error JavaScript.

Tidak ada error konsol, tidak ada request lokal yang gagal (status ≥ 400), dan tidak ada layout shift yang terlihat pada screenshot.

## 7. Files Changed

| File | Alasan |
|---|---|
| `app/views/components/brand.php` | Logo diganti `<img>` favicon.png dengan `object-contain` dan alt |
| `app/views/layouts/public-header.php` | MIME favicon menjadi `image/png` |
| `app/views/layouts/admin-header.php` | MIME favicon dan `aria-expanded` pada tombol sidebar |
| `public/admin/login.php` | MIME favicon, password tidak di-trim, pesan sukses logout |
| `app/Support/helpers.php` | `post_raw()` dan `like_pattern()` |
| `app/Support/validation.php` | Validasi urutan menolak input non-numerik |
| `app/Core/Auth.php` | Logout mempertahankan session untuk flash dan mengganti session ID |
| `app/Core/ImageUpload.php` | Batas dimensi 8000 × 8000 piksel |
| `app/Repositories/ServiceRepository.php` | Pencarian literal, `all()` untuk filter |
| `app/Repositories/PortfolioRepository.php` | Pencarian literal |
| `app/Repositories/FaqRepository.php` | Pencarian literal |
| `app/Repositories/MessageRepository.php` | Pencarian literal pada nama, email, subjek |
| `public/admin/portfolio-form.php` | Layanan draft tetap tampil sebagai opsi |
| `public/admin/portfolio.php` | Filter memakai semua layanan |
| `public/admin/index.php` | Nama/email di-truncate pada tabel pesan terbaru |
| `public/admin/messages.php` | Nama/email di-truncate pada tabel inbox |
| `app/views/components/pagination.php` | Escape href |
| `public/contact.php` | Atribut `class` ganda dihapus |
| `public/assets/js/ui.js` | Fokus modal, focus trap, Escape, klik di panel dropdown |
| `public/assets/js/admin.js` | Preview gambar dan status sidebar |
| `public/assets/css/app.css` | Hasil build Tailwind untuk utility baru |
| `tests/database_test.php` | Dua check baru (password, pola pencarian) |
| `tests/http_test.sh` | 21 check baru: favicon/logo, password berspasi, wildcard, kutip, urutan, pagination, konfirmasi logout |
| `screenshots/bugfix-*.png` | 12 screenshot hasil audit (mobile, tablet, desktop) |
| `CODE_BUGFIX_REPORT.md` | Laporan ini |

Tidak ada perubahan pada `database/schema.sql`, `database/seed.sql`, `.env`, `.env.example`, atau data seed.

## 8. Remaining Issues

1. **Virtual host Apache Laragon belum diverifikasi.** Semua pengujian memakai PHP built-in server. Path favicon dan logo sudah benar untuk `public/admin/`, tetapi perilaku di bawah vhost Apache belum diuji.
2. **Belum ada pembatasan percobaan login (rate limit).** Ini kebutuhan arsitektur, bukan bug; didokumentasikan dan tidak diterapkan.
3. **Password admin tidak diubah.** Tidak ada alasan teknis untuk mengubahnya pada audit ini.
4. **Gambar di dalam `favicon.png` memuat wordmark kecil.** Pada ukuran 36 px tulisan di dalam gambar tidak terbaca. Diperlukan aset logo khusus (simbol saja) atau lockup penuh tanpa teks samping bila ingin hasil visual maksimal.
5. **`AUDIT_REPORT.md` masih menyebut `favicon.svg`.** File itu tidak pernah ada di repository; laporan tersebut adalah catatan audit XAMPP sebelumnya dan tidak diubah.
6. **Pengujian browser memakai akun admin sementara** yang dibuat khusus audit lalu dihapus. Login dengan akun admin asli tidak diuji karena password-nya tidak tersedia.
7. **Tabel admin memakai `min-w-[720px]`.** Pada layar sangat sempit, tabel digulir di dalam kontainernya; ini perilaku desain yang sudah ada, bukan regresi.

## 9. Final Assessment

Proyek dalam kondisi stabil untuk melanjutkan ke persiapan deployment. Seluruh bug yang terbukti sudah diperbaiki, semua logo memakai satu aset yang sama, MIME favicon benar, dan tidak ada regresi pada pengujian database, HTTP, maupun browser.

Batasan yang harus diingat: proyek **tidak** dinyatakan bebas bug. Audit ini terbatas pada kode yang ada, data seed, dan lingkungan PHP built-in server. Virtual host Apache Laragon, pengujian beban, dan pengujian keamanan menyeluruh (misalnya rate limit dan audit dependensi) belum dilakukan. Sebelum deploy, jalankan ulang pengujian pada lingkungan Laragon dengan Apache, ganti akun admin contoh, dan pastikan kredensial produksi tidak memakai nilai dari repository.
