<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$pageTitle = 'Tentang — Nexa Digital Studio';
$pageDescription = 'Kenali Nexa Digital Studio: cerita perusahaan, visi, misi, nilai kerja, dan pendekatan kami dalam membangun produk digital.';
$currentPage = 'about';

$values = [
    ['icon' => 'shield', 'title' => 'Integritas', 'description' => 'Kami menyampaikan batasan, risiko, dan estimasi secara terbuka sejak awal.'],
    ['icon' => 'sparkles', 'title' => 'Sederhana', 'description' => 'Solusi paling sederhana yang benar lebih baik daripada fitur berlebihan.'],
    ['icon' => 'users', 'title' => 'Kolaboratif', 'description' => 'Keputusan penting dibahas bersama tim Anda, bukan ditentukan sepihak.'],
    ['icon' => 'check-circle', 'title' => 'Konsisten', 'description' => 'Desain, kode, dan dokumentasi mengikuti standar yang sama di setiap proyek.'],
];

$approach = [
    ['title' => 'Memahami konteks', 'description' => 'Kami mempelajari proses kerja, pengguna, dan kendala yang ada sebelum menyentuh desain.'],
    ['title' => 'Menyusun struktur', 'description' => 'Peta halaman, alur data, dan komponen disusun agar pekerjaan berikutnya tidak berulang.'],
    ['title' => 'Membangun bertahap', 'description' => 'Setiap tahap dapat diperiksa, sehingga koreksi dilakukan lebih awal dan murah.'],
    ['title' => 'Menyerahkan dengan rapi', 'description' => 'Anda menerima dokumentasi, panduan penggunaan, dan kode yang mudah dibaca.'],
];

require dirname(__DIR__) . '/app/views/layouts/public-header.php';

$eyebrow = 'Tentang Nexa';
$title = 'Studio digital yang percaya pada pekerjaan rapi dan komunikasi jelas.';
$lead = 'Kami membantu bisnis mengubah kebutuhan menjadi website dan aplikasi yang mudah digunakan, mudah dikelola, dan siap berkembang.';
$actions = [
    ['label' => 'Lihat layanan', 'href' => 'services.php', 'style' => 'btn-primary', 'icon' => 'arrow-right'],
    ['label' => 'Hubungi kami', 'href' => 'contact.php', 'style' => 'btn-secondary'],
];
require dirname(__DIR__) . '/app/views/components/page-hero.php';
?>

<section class="py-16 sm:py-24">
    <div class="container-page grid items-start gap-12 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <span class="section-eyebrow">Cerita kami</span>
            <h2 class="section-title mt-5">Berawal dari keinginan membuat pekerjaan digital lebih terasa jelas.</h2>
            <div class="mt-6 space-y-4 text-base leading-relaxed text-navy-600">
                <p>
                    Nexa Digital Studio didirikan sebagai studio kecil yang menangani proyek website dan aplikasi web untuk bisnis yang belum memiliki tim teknologi internal. Banyak pemilik bisnis tahu apa yang ingin mereka capai, tetapi kesulitan menerjemahkannya menjadi struktur halaman, alur data, dan prioritas pekerjaan.
                </p>
                <p>
                    Kami mengambil peran itu: menyusun kebutuhan menjadi rencana yang dapat dikerjakan, membangun antarmuka yang mudah dipahami, dan menjaga fondasi teknis tetap sederhana. Setiap proyek dikerjakan dengan cakupan yang disepakati di awal, sehingga tidak ada kejutan di tengah jalan.
                </p>
                <p>
                    Situs ini sendiri adalah proyek portofolio. Seluruh nama, proyek, dan data kontak di dalamnya adalah contoh yang dibuat untuk menunjukkan cara kerja kami.
                </p>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-3xl border border-navy-100 bg-navy-100">
                <img src="assets/images/about-team.jpg" alt="Tim Nexa Digital Studio berdiskusi di meja kerja" class="h-[360px] w-full object-cover sm:h-[440px]" loading="lazy" data-fallback>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="card p-6">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-50 text-accent-700">
                        <?= nexa_icon('compass', 'h-5 w-5') ?>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-navy-950">Visi</h3>
                    <p class="mt-2 text-sm leading-relaxed text-navy-600">Menjadi mitra teknologi yang membuat digitalisasi terasa masuk akal bagi bisnis kecil dan menengah.</p>
                </div>
                <div class="card p-6">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-50 text-accent-700">
                        <?= nexa_icon('list', 'h-5 w-5') ?>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-navy-950">Misi</h3>
                    <p class="mt-2 text-sm leading-relaxed text-navy-600">Membangun website dan aplikasi yang rapi, aman, mudah dirawat, serta didokumentasikan dengan baik.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-navy-100 bg-navy-50/60 py-16 sm:py-24">
    <div class="container-page">
        <?php
        $eyebrowText = 'Nilai kerja';
        $titleText = 'Empat prinsip yang kami pegang.';
        $leadText = 'Prinsip ini menentukan cara kami mengambil keputusan desain dan teknis di setiap proyek.';
        $sectionAlign = 'center';
        require dirname(__DIR__) . '/app/views/components/section-heading.php';
        $sectionAlign = 'left';
        ?>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($values as $value): ?>
                <div class="card p-6">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-navy-950 text-accent-400">
                        <?= nexa_icon($value['icon'], 'h-5 w-5') ?>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-navy-950"><?= $value['title'] ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-navy-600"><?= $value['description'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-16 sm:py-24">
    <div class="container-page grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <span class="section-eyebrow">Pendekatan</span>
            <h2 class="section-title mt-5">Cara kami bekerja bersama tim Anda.</h2>
            <p class="section-lead">Peran kami bukan hanya menulis kode, tetapi membantu memastikan keputusan digital selaras dengan tujuan bisnis.</p>
            <a href="contact.php" class="btn-secondary mt-7">
                Diskusikan kebutuhan
                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>

        <div class="lg:col-span-8">
            <ol class="relative space-y-4 border-l border-navy-200 pl-6">
                <?php foreach ($approach as $index => $item): ?>
                    <li class="relative">
                        <span class="absolute -left-[31px] top-1 inline-flex h-5 w-5 items-center justify-center rounded-full border border-navy-200 bg-white text-[10px] font-semibold text-navy-600"><?= $index + 1 ?></span>
                        <div class="card p-5">
                            <h3 class="text-base font-semibold text-navy-950"><?= $item['title'] ?></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-navy-600"><?= $item['description'] ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/app/views/components/cta-section.php'; ?>

<?php require dirname(__DIR__) . '/app/views/layouts/public-footer.php'; ?>
