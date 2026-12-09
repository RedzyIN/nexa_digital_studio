USE nexa_digital_studio;

INSERT INTO services
    (title, slug, short_description, description, icon, image_path, status, is_featured, sort_order)
VALUES
    (
        'Website Development',
        'website-development',
        'Website company profile yang cepat, responsif, dan mudah dikelola.',
        'Kami membangun website company profile dan landing page dengan struktur halaman yang jelas, tampilan responsif, dan alur navigasi yang mudah dipahami pengunjung. Setiap halaman dirancang untuk menyampaikan informasi perusahaan secara ringkas, mulai dari profil, layanan, portofolio, hingga formulir kontak. Website dibangun dengan HTML5, Tailwind CSS, PHP Native, dan MySQL agar mudah dirawat oleh tim internal.',
        'globe',
        NULL,
        'published',
        1,
        1
    ),
    (
        'Custom Web Application',
        'custom-web-application',
        'Aplikasi web internal yang disesuaikan dengan alur kerja bisnis Anda.',
        'Layanan ini membantu bisnis mengganti pencatatan manual dengan aplikasi web yang sesuai proses kerja internal. Cakupan pekerjaan meliputi analisis alur kerja, perancangan struktur data, pembuatan antarmuka admin, serta implementasi autentikasi dan validasi input. Aplikasi dibangun dengan PHP Native dan MySQL sehingga ringan, mudah dipasang pada hosting umum, dan mudah dikembangkan pada tahap berikutnya.',
        'code',
        NULL,
        'published',
        1,
        2
    ),
    (
        'IT Consultation',
        'it-consultation',
        'Pendampingan teknis untuk memilih solusi digital yang tepat dan terukur.',
        'Konsultasi IT membantu tim Anda menentukan prioritas digitalisasi, memilih teknologi yang sesuai kapasitas tim, dan menyusun rencana kerja yang realistis. Sesi konsultasi mencakup peninjauan kebutuhan, audit sederhana sistem yang berjalan, serta rekomendasi langkah teknis beserta perkiraan usaha dan risiko. Hasil konsultasi disampaikan dalam dokumen ringkas yang mudah dibaca oleh tim non-teknis.',
        'compass',
        NULL,
        'published',
        1,
        3
    ),
    (
        'Digital System Management',
        'digital-system-management',
        'Perawatan dan pengelolaan sistem digital secara berkala.',
        'Kami membantu menjaga sistem digital tetap berjalan stabil melalui pemeriksaan rutin, pembaruan konten, pencadangan data, dan penanganan masalah teknis dasar. Layanan ini cocok untuk bisnis yang sudah memiliki website atau aplikasi tetapi belum memiliki tim teknis internal. Setiap periode pengelolaan disertai laporan singkat berisi pekerjaan yang dilakukan dan rekomendasi perbaikan.',
        'settings',
        NULL,
        'published',
        0,
        4
    ),
    (
        'UI Design Exploration',
        'ui-design-exploration',
        'Eksplorasi konsep antarmuka untuk kebutuhan presentasi internal.',
        'Layanan konsep untuk menyusun arah visual antarmuka sebelum tahap pengembangan dimulai. Cakupan meliputi pemilihan warna, tipografi, dan susunan komponen dasar pada beberapa halaman contoh.',
        'layers',
        NULL,
        'draft',
        0,
        5
    );

INSERT INTO portfolio_projects
    (service_id, title, slug, client_name, summary, description, thumbnail_path, project_url, completed_at, status, is_featured, sort_order)
VALUES
    (
        (SELECT id FROM services WHERE slug = 'website-development'),
        'Northline Consulting Website',
        'northline-consulting-website',
        'Concept Project',
        'Website company profile untuk firma konsultasi bisnis fiktif dengan halaman layanan dinamis.',
        'Proyek konsep ini menampilkan website company profile untuk Northline Consulting, sebuah firma konsultasi bisnis fiktif. Halaman beranda memuat ringkasan layanan, alur kerja, dan formulir kontak. Daftar layanan dan studi kasus diambil dari database sehingga pengelola dapat memperbarui konten tanpa mengubah kode. Fokus pengerjaan adalah struktur halaman yang mudah dipindai dan tampilan yang stabil pada layar ponsel.',
        NULL,
        NULL,
        '2026-03-14',
        'published',
        1,
        1
    ),
    (
        (SELECT id FROM services WHERE slug = 'custom-web-application'),
        'Inventaris Gudang Demo',
        'inventaris-gudang-demo',
        'Internal Showcase',
        'Dashboard inventaris sederhana dengan pencatatan barang masuk, barang keluar, dan stok minimum.',
        'Dashboard inventaris ini dibuat sebagai bahan demo internal untuk mensimulasikan pencatatan stok pada usaha kecil. Admin dapat menambah barang, mencatat transaksi masuk dan keluar, serta melihat daftar barang yang berada di bawah batas stok minimum. Seluruh data disimpan di MySQL dan ditampilkan melalui halaman admin yang dilindungi login. Proyek ini adalah studi kasus demo, bukan pekerjaan untuk klien nyata.',
        NULL,
        NULL,
        '2026-05-02',
        'published',
        1,
        2
    ),
    (
        (SELECT id FROM services WHERE slug = 'custom-web-application'),
        'Sistem Pemesanan Ruang Demo',
        'sistem-pemesanan-ruang-demo',
        'Demo Case Study',
        'Alur pemesanan ruang rapat dengan kalender sederhana dan daftar permintaan masuk.',
        'Studi kasus demo ini memperlihatkan alur pemesanan ruang rapat pada kantor berskala kecil. Pengguna memilih tanggal dan jam, lalu admin meninjau permintaan pada halaman daftar. Sistem menolak jadwal yang bertabrakan dan menampilkan status permintaan secara jelas. Data disimpan di MySQL dengan struktur tabel yang memisahkan ruang, jadwal, dan pemesanan.',
        NULL,
        NULL,
        '2026-06-20',
        'published',
        0,
        3
    ),
    (
        (SELECT id FROM services WHERE slug = 'digital-system-management'),
        'Analitik Penjualan Simulasi',
        'analitik-penjualan-simulasi',
        'Concept Project',
        'Halaman ringkasan penjualan untuk data simulasi dengan filter periode dan ekspor ringkas.',
        'Proyek konsep ini menunjukkan cara menyajikan ringkasan penjualan dari data simulasi dalam satu halaman yang mudah dibaca. Pengguna dapat memilih periode, melihat total transaksi, dan memeriksa daftar produk terlaris. Data yang dipakai sepenuhnya simulasi dan tidak mewakili performa bisnis nyata. Fokus teknis proyek adalah query agregasi MySQL yang rapi dan tampilan tabel yang tetap terbaca di layar kecil.',
        NULL,
        NULL,
        '2026-03-02',
        'draft',
        0,
        4
    );

INSERT INTO faqs
    (question, answer, status, sort_order)
VALUES
    (
        'Layanan apa saja yang ditawarkan Nexa Digital Studio?',
        'Nexa Digital Studio menyediakan empat layanan utama: Website Development, Custom Web Application, IT Consultation, dan Digital System Management. Setiap layanan dapat disesuaikan dengan kebutuhan dan anggaran proyek.',
        'published',
        1
    ),
    (
        'Berapa lama proses pembuatan website company profile?',
        'Website company profile sederhana biasanya memerlukan dua sampai empat minggu setelah materi konten dan gambar diterima. Durasi dapat berubah sesuai jumlah halaman dan kebutuhan integrasi tambahan.',
        'published',
        2
    ),
    (
        'Apakah saya perlu menyiapkan konten sendiri?',
        'Kami menyarankan Anda menyiapkan profil perusahaan, daftar layanan, dan contoh proyek. Jika belum tersedia, kami membantu menyusun kerangka konten bersama tim Anda pada tahap awal proyek.',
        'published',
        3
    ),
    (
        'Apakah website dapat dikelola tanpa developer?',
        'Ya. Website menyediakan panel admin untuk mengelola layanan, portofolio, dan FAQ. Admin dapat menambah, mengubah, atau menghapus konten melalui formulir yang sudah disediakan.',
        'published',
        4
    ),
    (
        'Bagaimana cara menghubungi Nexa Digital Studio?',
        'Gunakan formulir pada halaman kontak atau kirim email ke hello@nexadigital.example. Ini adalah alamat demo untuk keperluan portofolio, bukan alamat email aktif.',
        'published',
        5
    ),
    (
        'Apakah tersedia paket perawatan bulanan?',
        'Kami sedang menyiapkan paket perawatan bulanan untuk pembaruan konten, pencadangan data, dan pemeriksaan keamanan dasar. Detail paket akan diumumkan kemudian.',
        'draft',
        6
    );

INSERT INTO contact_messages
    (name, email, phone, subject, message, status, created_at, updated_at)
VALUES
    (
        'Raka Pradana',
        'raka.pradana@example.com',
        '0812-0000-1111',
        'Permintaan penawaran website company profile',
        'Halo Nexa Digital Studio, kami sedang menyiapkan website company profile untuk usaha keluarga di bidang distribusi. Kami ingin tahu perkiraan biaya dan waktu pengerjaan untuk enam halaman utama. Terima kasih.',
        'new',
        '2026-11-28 09:14:00',
        '2026-11-28 09:14:00'
    ),
    (
        'Sinta Maharani',
        'sinta.maharani@example.com',
        NULL,
        'Konsultasi struktur database',
        'Selamat pagi, tim Nexa. Kami memiliki aplikasi pencatatan sederhana yang mulai lambat saat data bertambah. Apakah layanan konsultasi IT bisa membantu meninjau struktur database kami? Mohon informasi jadwal dan kebutuhan dokumennya.',
        'read',
        '2026-12-01 14:35:00',
        '2026-12-02 08:05:00'
    ),
    (
        'Dimas Aditya',
        'dimas.aditya@example.com',
        '0857-0000-2222',
        'Pertanyaan tentang pengelolaan sistem',
        'Halo, kami ingin menanyakan paket pengelolaan sistem digital untuk website yang sudah berjalan. Apakah termasuk pembaruan konten rutin dan pencadangan data bulanan? Terima kasih atas jawabannya.',
        'replied',
        '2026-12-03 10:22:00',
        '2026-12-04 11:40:00'
    ),
    (
        'Nadia Kusuma',
        'nadia.kusuma@example.com',
        '0813-0000-3333',
        'Permintaan demo dashboard inventaris',
        'Hai, saya melihat studi kasus dashboard inventaris pada halaman portofolio. Apakah kami bisa melihat demo alur pencatatan stok barang secara langsung? Kami ingin memahami cara kerja filter stok minimum. Terima kasih.',
        'new',
        '2026-12-07 16:48:00',
        '2026-12-07 16:48:00'
    );

UPDATE services SET image_path = 'assets/images/hero-workspace.jpg' WHERE slug = 'website-development';
UPDATE services SET image_path = 'assets/images/project-inventory.jpg' WHERE slug = 'custom-web-application';
UPDATE services SET image_path = 'assets/images/project-consulting.jpg' WHERE slug = 'it-consultation';
UPDATE services SET image_path = 'assets/images/project-analytics.jpg' WHERE slug = 'digital-system-management';

UPDATE portfolio_projects SET thumbnail_path = 'assets/images/hero-workspace.jpg' WHERE slug = 'northline-consulting-website';
UPDATE portfolio_projects SET thumbnail_path = 'assets/images/project-inventory.jpg' WHERE slug = 'inventaris-gudang-demo';
UPDATE portfolio_projects SET thumbnail_path = 'assets/images/project-booking.jpg' WHERE slug = 'sistem-pemesanan-ruang-demo';
UPDATE portfolio_projects SET thumbnail_path = 'assets/images/project-analytics.jpg' WHERE slug = 'analitik-penjualan-simulasi';
