# FINAL UI/UX REPORT — Nexa Digital Studio

Tanggal: 10 Desember 2026
Commit awal: `aeedfe2` (branch `main`, working tree bersih sebelum pekerjaan ini)
Lingkungan: Laragon PHP 8.3.37, MySQL 8.4.3, Chrome 144 headless (CDP), Windows.
Cakupan: tampilan publik dan admin, konten, fungsionalitas elemen UI, responsive, pengujian. Tanpa deployment, tanpa commit.

## 1. Ringkasan Kondisi Awal

Working tree bersih pada commit `aeedfe2`. Audit backend sebelumnya (12/12 database, 78/78 HTTP, 476/476 browser) tidak diulang; fokus pekerjaan ini adalah tampilan, konten, dan elemen UI.

Kondisi yang ditemukan saat membaca kode dan melihat halaman:

- Halaman login menampilkan nama file developer (`scripts/create_admin.php`).
- Dashboard admin menampilkan empty state yang mengumumkan modul log yang belum ada.
- Halaman detail pesan memuat kalimat tentang lingkup versi aplikasi.
- Checkbox "Ingat saya di perangkat ini" tidak memiliki backend sama sekali.
- Footer memuat tiga ikon sosial yang hanya `<span>` dekoratif tanpa tautan.
- Navigasi publik berbahasa Inggris (Home, About, Services) di dalam situs berbahasa Indonesia; label form kontak juga Inggris (Full name, Subject, Message).
- Halaman layanan mengulang tiga poin manfaat yang sama di keempat kartu, tanpa gambar.
- Halaman beranda memuat dua elemen melayang (kartu "Alur kerja" dan badge "layanan aktif") yang menduplikasi section lain, satu strip kepercayaan tiga poin yang menduplikasi section "Alasan memilih Nexa", serta teks judul bergradien.
- Teks "Dibangun dengan PHP Native, MySQL, dan Tailwind CSS" tampil di footer publik.
- Nama bulan tampil dalam bahasa Inggris ("07 Dec 2026").
- Tabel dashboard memotong subjek pesan menjadi ±20 karakter tanpa tooltip.

## 2. Temuan Masalah UI/UX

| # | Temuan | Bukti | Tingkat | Status |
|---|---|---|---|---|
| 1 | Nama skrip developer tampil di halaman login | `public/admin/login.php` | Tinggi | Diperbaiki |
| 2 | Empty state "modul log" mengumumkan fitur yang tidak ada | `public/admin/index.php` | Tinggi | Diperbaiki |
| 3 | Checkbox "Ingat saya" tanpa backend (fitur palsu) | `public/admin/login.php`, `app/Core/Auth.php` | Tinggi | Dihapus |
| 4 | Tiga ikon sosial dekoratif terlihat dapat diklik | `app/views/layouts/public-footer.php` | Sedang | Dihapus |
| 5 | Kalimat lingkup versi pada detail pesan | `public/admin/message-detail.php` | Sedang | Diganti panduan pemakaian |
| 6 | Navigasi dan label form campur bahasa Inggris/Indonesia | header, footer, `public/contact.php` | Sedang | Diseragamkan ke Indonesia |
| 7 | Poin manfaat identik diulang di 4 kartu layanan | `public/services.php` | Sedang | Diganti gambar layanan |
| 8 | Elemen melayang dan strip kepercayaan yang menduplikasi section lain | `public/index.php` | Sedang | Dihapus |
| 9 | Teks judul bergradien dan tekstur grid berulang di setiap hero | `public/index.php`, `page-hero.php` | Rendah | Disederhanakan |
| 10 | Glow blur ganda pada setiap panel CTA | `cta-section.php` | Rendah | Diganti garis aksen |
| 11 | Informasi stack teknologi di footer publik | `public-footer.php` | Rendah | Dihapus |
| 12 | Nama bulan berbahasa Inggris | `app/Support/helpers.php` | Rendah | Diperbaiki |
| 13 | Subjek pesan terpotong tanpa tooltip di tabel dashboard | `public/admin/index.php`, `messages.php` | Rendah | Tooltip ditambahkan |
| 14 | Badge status melebar penuh pada detail pesan versi mobile | `public/admin/message-detail.php` | Rendah | Diperbaiki |
| 15 | Kartu statistik dashboard satu kolom pada 390 px | `public/admin/index.php` | Rendah | Dua kolom |

## 3. Informasi Debugging yang Dihapus atau Diperbaiki

| Lokasi | Teks sebelumnya | Teks sekarang |
|---|---|---|
| Login, bawah form | "Akun admin dibuat melalui `scripts/create_admin.php`. Tidak ada registrasi publik." | "Halaman ini khusus untuk administrator Nexa Digital Studio. Tidak ada pendaftaran akun publik." |
| Login, panel kiri bawah | "Data di panel ini tersimpan di database." | "Website portofolio Nexa Digital Studio." |
| Dashboard admin | "Belum ada aktivitas tercatat / Riwayat perubahan konten akan tampil di sini setelah modul log ditambahkan." | Dihapus; diganti kartu "Perlu ditinjau" berisi angka nyata |
| Detail pesan admin | "Membalas email dari dalam dashboard tidak termasuk dalam lingkup versi ini." | "Balasan dikirim melalui aplikasi email Anda. Buka aplikasi email, lalu ubah status pesan menjadi Replied setelah membalas." |
| Footer admin | "Data tersimpan di database MySQL." | Dihapus |
| Footer publik | "Dibangun dengan PHP Native, MySQL, dan Tailwind CSS." | Dihapus |
| Dashboard, hint statistik | "Dari total layanan di database" | "Termasuk layanan draft" |

Hasil pencarian ulang pada seluruh teks yang tampil: tidak ada lagi `scripts/`, `create_admin`, `database`, `MySQL`, `SQL`, `SELECT`, TODO, FIXME, atau nama direktori proyek.

Yang sengaja dipertahankan karena memang informasi jujur untuk pengunjung: keterangan "Website ini adalah proyek portofolio...", label "Data demo" pada kontak, catatan studi kasus konsep di halaman portofolio, dan kalimat "Tautan proyek belum tersedia karena ini adalah studi kasus konsep."

## 4. Elemen UI yang Sebelumnya Tidak Berfungsi

| Elemen | Kondisi | Tindakan |
|---|---|---|
| Checkbox "Ingat saya di perangkat ini" | Tidak ada kode yang membaca nilai `remember`; session tetap berakhir saat browser ditutup | Checkbox dihapus. Mekanisme autentikasi tidak diubah |
| Ikon LinkedIn, Instagram, GitHub di footer | `<span>` tanpa `href`, hanya berisi teks "(contoh)" | Dihapus |
| Kartu "Alur kerja" di hero dan badge "layanan aktif" | Informasi statis yang menduplikasi section lain | Dihapus |
| Strip kepercayaan tiga poin di bawah hero | Mengulang klaim yang sudah ada di section "Alasan memilih Nexa" | Dihapus |
| Kartu "Aktivitas" | Empty state dengan janji fitur | Diganti kartu "Perlu ditinjau": pesan baru, layanan draft, proyek draft, dengan tautan ke daftar terfilter |

Elemen yang diperiksa dan terbukti berfungsi (tidak diubah): menu mobile, akordeon FAQ, dropdown pengguna admin, modal hapus (beserta Escape dan focus trap), sidebar admin (backdrop, Escape, `aria-expanded`), tombol tampilkan password, pratinjau gambar di form, validasi form sisi klien, pencarian dan filter admin, pagination, ubah status pesan, logout, dan tautan `mailto`.

## 5. Perbaikan Visual yang Dilakukan

| Area | Sebelum | Sesudah | Alasan |
|---|---|---|---|
| Judul hero beranda | Dua baris dengan teks bergradien `accent-600 → accent-400` | Satu warna `accent-700` pada frasa kunci | Gradien pada teks menurunkan kontras dan terlihat generik |
| Hero beranda dan page-hero | Gradien radial + tekstur grid 48–56 px | Gradien radial saja | Tekstur grid berulang di semua halaman tanpa fungsi |
| Panel CTA | `rounded-3xl` dengan dua blur blob 72 × 72 | Panel navy dengan garis aksen kiri 4 px, tanpa blur | Blur dekoratif tidak menambah informasi |
| Eyebrow pada panel CTA dan section gelap | Pil berbingkai di setiap panel | Teks label huruf besar berwarna aksen | Jumlah badge dikurangi |
| Beranda | 8 section termasuk strip kepercayaan dan elemen melayang | 7 section: hero, tentang, layanan, portofolio, alasan, proses, FAQ, CTA | Setiap section punya tujuan tunggal, tidak ada pengulangan |
| Grid layanan beranda | 4 kolom berisi 3 kartu (ada kolom kosong) | 3 kolom, kartu mengisi baris | Proporsi grid sesuai jumlah data nyata |
| Halaman layanan | Kolom kanan berisi 3 poin manfaat yang sama untuk semua layanan | Gambar layanan dari database + tanggal pembaruan | Menghapus pengulangan, menambah konteks visual |
| Judul proses di beranda | Consultation, Planning, Development, Delivery | Konsultasi, Perencanaan, Pengembangan, Peluncuran | Konsistensi bahasa |
| Footer publik | Kolom sosial + baris stack teknologi | Kolom kontak, tanpa elemen dekoratif | Mengurangi elemen tanpa fungsi |
| Tabel dashboard | Subjek terpotong tanpa keterangan | Lebar kolom tetap, tooltip judul/email | Keterbacaan data |
| Badge status detail pesan (mobile) | Melebar selebar kontainer | Rata kiri sesuai ukuran isi | Konsistensi komponen badge |

Palet navy dan aksen, font Plus Jakarta Sans, sudut kartu, dan struktur komponen tidak diubah. Logo tetap memakai `public/assets/images/favicon.png` pada kotak 40 × 40.

## 6. Perbaikan Responsive Design

Viewport uji: 390 × 844, 768 × 1024, 1440 × 900 (Chrome headless, device metrics override).

| Area | Hasil |
|---|---|
| Horizontal overflow | 0 px pada 17 halaman × 3 viewport (pemeriksaan `scrollWidth - innerWidth`) |
| Gambar rusak | 0 (`naturalWidth === 0`) |
| Request gagal | 0 (status ≥ 400 pada origin yang sama) |
| Error konsol | 0 |
| Navigasi mobile | Terbuka dan tertutup; `aria-expanded` berubah; panel menutup setelah tautan diklik |
| Sidebar admin (390 px) | Terbuka dengan backdrop, tertutup dengan Escape, fokus kembali ke tombol |
| Modal hapus (390 px) | Berada di dalam viewport (`getBoundingClientRect`), tertutup dengan Escape |
| Tabel admin | Tetap dapat digulir di dalam kontainernya; dashboard memakai daftar kartu di bawah 768 px |
| Statistik dashboard (390 px) | Dua kolom, bukan satu kolom penuh |
| Form kontak dan login | Kolom tunggal, label dan pesan error tidak terpotong |

## 7. Daftar File yang Berubah

| File | Perubahan |
|---|---|
| `app/views/layouts/public-header.php` | Label navigasi Indonesia, CTA "Mulai proyek" |
| `app/views/layouts/public-footer.php` | Label navigasi Indonesia, ikon sosial dan baris stack teknologi dihapus |
| `app/views/layouts/admin-footer.php` | Kalimat "Data tersimpan di database MySQL" dihapus |
| `app/views/components/cta-section.php` | Blur blob dihapus, garis aksen, eyebrow tanpa pil |
| `app/views/components/page-hero.php` | Lapisan tekstur grid dihapus |
| `app/views/components/project-card.php` | "View case study" → "Lihat studi kasus", label cadangan "Proyek" |
| `app/Support/helpers.php` | `format_date()` memakai nama bulan Indonesia |
| `public/index.php` | Judul hero, eyebrow, strip kepercayaan dan elemen melayang dihapus, grid layanan 3 kolom, judul proses Indonesia |
| `public/about.php` | Judul halaman dan eyebrow Indonesia |
| `public/services.php` | Eyebrow Indonesia, kolom manfaat berulang diganti gambar layanan |
| `public/portfolio.php` | Judul halaman, eyebrow, label section Indonesia |
| `public/portfolio-detail.php` | Breadcrumb dan label detail Indonesia ("Terbit", "Jenis keterlibatan") |
| `public/faq.php` | Tidak diubah |
| `public/contact.php` | Label form Indonesia, judul halaman dan eyebrow Indonesia |
| `public/admin/login.php` | Checkbox "Ingat saya" dihapus, catatan implementasi diganti, badge "Panel admin" |
| `public/admin/index.php` | Empty state "modul log" diganti kartu "Perlu ditinjau", lebar kolom tabel, tooltip, statistik 2 kolom di mobile, hint statistik |
| `public/admin/messages.php` | Tooltip pada kolom pengirim dan subjek |
| `public/admin/message-detail.php` | Kalimat lingkup versi diganti panduan, badge rata kiri di mobile |
| `public/assets/css/app.css` | Hasil build Tailwind untuk utility baru |
| `screenshots/final-*.png` | 25 screenshot hasil akhir (21 per halaman, 4 tangkapan satu halaman penuh) |
| `FINAL_UI_UX_REPORT.md` | Laporan ini |

Tidak ada perubahan pada `database/schema.sql`, `database/seed.sql`, `.env`, `.env.example`, `tailwind.config.js`, JavaScript, mekanisme autentikasi, atau sistem upload.

## 8. Hasil Pengujian Sebelum dan Sesudah

| Pengujian | Sebelum | Sesudah | Status |
|---|---|---|---|
| PHP lint (semua file PHP) | PASS | PASS (0 error) | PASS |
| `node --check` (`ui.js`, `main.js`, `admin.js`, `tailwind.config.js`) | PASS | PASS | PASS |
| `npm run build:css` | PASS | PASS | PASS |
| Database test | 12/12 | 12/12 | PASS |
| HTTP test | 78/78 | 78/78 | PASS |
| Browser audit | 476/476 (audit sebelumnya) | 236/236 (skrip baru, cakupan berbeda) | PASS |
| Cleanup data uji | Bersih | Bersih: 5 layanan, 4 proyek, 6 FAQ, 4 pesan, 1 admin, `storage/uploads` hanya `.gitkeep` | PASS |
| Teks internal di halaman publik dan admin | Ada 7 kemunculan | 0 | PASS |
| Checkbox "Ingat saya" | Ada, tanpa fungsi | Tidak ada | PASS |
| Laragon Apache virtual host | NOT VERIFIED | NOT VERIFIED | NOT VERIFIED |

Catatan jumlah tes browser: skrip audit lama sudah dihapus, jadi angka 476 dan 236 tidak sebanding. Skrip baru menjalankan 236 check: 192 untuk 16 halaman × 3 viewport (konsol, request gagal, gambar rusak, overflow), 21 untuk halaman login pada 3 viewport (termasuk pemeriksaan teks), dan 44 untuk login, interaksi (menu mobile, akordeon, validasi kontak, sidebar, modal, dropdown, logout), serta pemeriksaan teks terlarang pada halaman publik.

Database dan HTTP test tidak berubah jumlahnya karena tidak ada tes yang ditambah atau dihapus.

Pengujian memakai PHP built-in server pada `127.0.0.1:8020` dan akun admin sementara yang dibuat khusus audit lalu dihapus dengan SQL. Data seed dan akun `admin@example.com` tidak diubah.

## 9. Screenshot Hasil Akhir

Semua di folder `screenshots/`:

| Halaman | 390 × 844 | 768 × 1024 | 1440 × 900 |
|---|---|---|---|
| Beranda | `final-390-home.png` | `final-768-home.png` | `final-1440-home.png` |
| Layanan | `final-390-services.png` | `final-768-services.png` | `final-1440-services.png` |
| Detail portofolio | `final-390-portfolio-detail.png` | `final-768-portfolio-detail.png` | `final-1440-portfolio-detail.png` |
| Kontak | `final-390-contact.png` | `final-768-contact.png` | `final-1440-contact.png` |
| Login | `final-390-login.png` | `final-768-login.png` | `final-1440-login.png` |
| Dashboard admin | `final-390-admin-dashboard.png` | `final-768-admin-dashboard.png` | `final-1440-admin-dashboard.png` |
| Detail pesan admin | `final-390-admin-message-detail.png` | `final-768-admin-message-detail.png` | `final-1440-admin-message-detail.png` |

Tangkapan satu halaman penuh untuk meninjau section di bawah lipatan: `final-full-home-1440.png`, `final-full-home-390.png`, `final-full-services-1440.png`, `final-full-about-1440.png`.

Pembanding sebelum perubahan: `bugfix-desktop-home.png`, `bugfix-mobile-home.png`, `bugfix-desktop-services.png`, `bugfix-desktop-login.png`, `bugfix-mobile-login.png`, `bugfix-desktop-admin-dashboard.png` (dibuat pada audit sebelumnya).

Cara peninjauan visual: screenshot dibuka dan diperiksa satu per satu (beranda penuh pada desktop dan mobile, layanan, tentang, login, dashboard, detail pesan). Tidak ada alat pembanding gambar otomatis; penilaian visual dilakukan dengan mata pada tangkapan tersebut.

## 10. Masalah yang Belum Terselesaikan

1. **Laragon Apache virtual host belum diuji.** Semua pengujian memakai PHP built-in server. Apache tidak berjalan pada saat audit ini.
2. **Logo masih memakai lockup penuh.** `favicon.png` memuat simbol, tulisan NEXA, dan DIGITAL STUDIO. Pada kotak 36 px tulisan di dalam gambar tidak terbaca. Sesuai batasan, file tidak diganti.
3. **Status di panel admin masih berbahasa Inggris** (Published, Draft, New, Read, Replied). Dipertahankan sebagai istilah status teknis; mengubahnya menyentuh banyak komponen dan data.
4. **Belum ada pembatasan percobaan login (rate limit).** Kebutuhan arsitektur, bukan temuan UI.
5. **Subjek pesan masih terpotong pada tabel dashboard** di layar 1440 px karena kartu pesan hanya selebar dua kolom dari tiga. Tooltip dan halaman detail menyediakan teks lengkap.
6. **Gambar stok** (`hero-workspace.jpg`, `about-team.jpg`, dan empat gambar proyek) sudah ada di repository dan dipakai apa adanya. Tidak ada gambar AI baru yang dibuat.
7. **Interaksi diuji dengan klik sintetis lewat DevTools protocol**, bukan klik manual pengguna. Keyboard diuji hanya untuk Escape dan Tab di dalam modal.
8. **Angka "Pesan baru" pada dashboard** mengikuti data seed (3 dari 4 pesan berstatus `new`); angka ini bukan metrik nyata perusahaan.

## 11. Status Pengujian Apache Laragon

**NOT VERIFIED.**

- Apache tidak berjalan (tidak ada listener pada port 80) dan tidak ada virtual host yang dikonfigurasi untuk folder ini pada saat audit.
- Semua pengujian memakai `php -S 127.0.0.1:8020 -t public`.
- Path logo dan favicon tetap benar untuk halaman publik maupun `public/admin/`, karena prefix dihitung dari `SCRIPT_NAME`, tetapi perilaku di bawah Apache belum dibuktikan.

Langkah verifikasi manual: jalankan Apache di Laragon, arahkan document root virtual host ke `public/`, buka `http://nexa.test`, lalu periksa favicon, logo, dan halaman admin.

## Penutup

Perubahan pada pekerjaan ini terbatas pada teks yang tampil, elemen dekoratif, satu helper format tanggal, dan build CSS. Struktur database, mekanisme autentikasi, sistem upload, CRUD, dan desain dasar tidak diubah. Seluruh regression test yang ada lulus dan data seed kembali utuh setelah pengujian.

Proyek **tidak** dinyatakan bebas masalah. Butir pada bagian 10 masih terbuka, dan verifikasi Apache Laragon belum dilakukan. Tidak ada commit atau push pada pekerjaan ini.
