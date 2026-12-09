<?php

require dirname(__DIR__) . '/app/bootstrap.php';
require BASE_PATH . '/app/Support/validation.php';

$siteConfig = require BASE_PATH . '/config/site.php';
$company = $siteConfig['company'];

$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => '',
];

if (query_string('service') !== '') {
    foreach (ServiceRepository::allPublished() as $service) {
        if ($service['slug'] === query_string('service')) {
            $values['subject'] = 'Konsultasi ' . $service['title'];
            break;
        }
    }
}

if (is_post()) {
    require_csrf();

    $values = [
        'name' => post_string('name'),
        'email' => post_string('email'),
        'subject' => post_string('subject'),
        'message' => post_string('message'),
    ];

    $errors = validate_contact_input($values);

    if ($errors === []) {
        try {
            MessageRepository::create([
                'name' => $values['name'],
                'email' => $values['email'],
                'subject' => $values['subject'],
                'message' => $values['message'],
                'status' => 'new',
            ]);

            flash_set('success', 'Terima kasih, ' . $values['name'] . '. Pesan Anda sudah kami terima dan akan dibalas pada hari kerja berikutnya.');
            redirect('contact.php?sent=1');
        } catch (PDOException $exception) {
            error_log('Penyimpanan pesan kontak gagal: ' . $exception->getMessage());
            $errors['form'] = 'Pesan gagal dikirim karena kendala server. Coba lagi beberapa saat lagi.';
        }
    }
}

$sentMessage = flash_get('success');

$pageTitle = 'Contact — Nexa Digital Studio';
$pageDescription = 'Hubungi Nexa Digital Studio untuk konsultasi website, aplikasi web, dan pengelolaan sistem digital.';
$currentPage = 'contact';

require dirname(__DIR__) . '/app/views/layouts/public-header.php';

$eyebrow = 'Contact';
$title = 'Mari bicarakan kebutuhan digital Anda.';
$lead = 'Kirim pesan melalui formulir atau hubungi kami langsung. Kami akan membalas pada hari kerja berikutnya.';
require dirname(__DIR__) . '/app/views/components/page-hero.php';
?>

<section class="py-16 sm:py-24">
    <div class="container-page grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <h2 class="text-2xl font-semibold text-navy-950">Informasi kontak</h2>
            <p class="mt-3 text-sm leading-relaxed text-navy-600">Data kontak di bawah adalah contoh untuk keperluan portofolio, bukan kanal aktif.</p>

            <ul class="mt-8 space-y-4">
                <?php foreach ([
                    ['icon' => 'mail', 'label' => 'Email', 'value' => $company['email'], 'note' => 'Balasan dalam 1 hari kerja'],
                    ['icon' => 'phone', 'label' => 'Telepon', 'value' => $company['phone'], 'note' => 'Senin - Jumat, 09.00 - 18.00 WIB'],
                    ['icon' => 'map-pin', 'label' => 'Lokasi', 'value' => $company['address'], 'note' => $company['address_line']],
                ] as $item): ?>
                    <li class="card flex items-start gap-4 p-5">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-navy-950 text-accent-400">
                            <?= nexa_icon($item['icon'], 'h-5 w-5') ?>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-navy-500"><?= e($item['label']) ?></p>
                            <p class="mt-1 text-sm font-semibold text-navy-900"><?= e($item['value']) ?></p>
                            <p class="mt-1 text-xs text-navy-500"><?= e($item['note']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-6 rounded-2xl border border-navy-100 bg-navy-50/60 p-6">
                <div class="flex items-center gap-2 text-sm font-semibold text-navy-900">
                    <?= nexa_icon('clock', 'h-4 w-4 text-accent-600') ?>
                    Jam kerja
                </div>
                <p class="mt-2 text-sm text-navy-600">Senin sampai Jumat, 09.00 - 18.00 WIB. Sabtu dan Minggu tutup.</p>
            </div>
        </div>

        <div class="lg:col-span-7">
            <?php if ($sentMessage !== null): ?>
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-relaxed text-emerald-800" role="status">
                    <?= nexa_icon('check-circle', 'mt-0.5 h-4 w-4 shrink-0') ?>
                    <p><?= e($sentMessage) ?></p>
                </div>
            <?php endif; ?>

            <?php if (has_error($errors, 'form')): ?>
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-700" role="alert">
                    <?= nexa_icon('alert-triangle', 'mt-0.5 h-4 w-4 shrink-0') ?>
                    <p><?= e(field_error($errors, 'form')) ?></p>
                </div>
            <?php endif; ?>

            <form class="card p-6 sm:p-8" id="contact-form" method="post" action="contact.php" novalidate data-validate-form>
                <?= Csrf::field() ?>
                <h2 class="text-2xl font-semibold text-navy-950">Kirim pesan</h2>
                <p class="mt-2 text-sm text-navy-600">Isi formulir di bawah. Kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>

                <div class="mt-6 grid gap-5 sm:grid-cols-2" data-form-fields>
                    <div data-field class="<?= has_error($errors, 'name') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="contact-name">Full name <span class="text-red-500">*</span></label>
                        <input class="form-input" id="contact-name" name="name" type="text" autocomplete="name" placeholder="Nama lengkap Anda" required minlength="2" maxlength="100" value="<?= e($values['name']) ?>" data-field-input>
                        <p class="form-error" data-error-for="name"><?= has_error($errors, 'name') ? e(field_error($errors, 'name')) : 'Masukkan nama minimal 2 karakter.' ?></p>
                    </div>

                    <div data-field class="<?= has_error($errors, 'email') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="contact-email">Email <span class="text-red-500">*</span></label>
                        <input class="form-input" id="contact-email" name="email" type="email" autocomplete="email" placeholder="nama@perusahaan.com" required maxlength="150" value="<?= e($values['email']) ?>" data-field-input>
                        <p class="form-error" data-error-for="email"><?= has_error($errors, 'email') ? e(field_error($errors, 'email')) : 'Masukkan alamat email yang valid.' ?></p>
                    </div>

                    <div class="sm:col-span-2" data-field class="<?= has_error($errors, 'subject') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="contact-subject">Subject <span class="text-red-500">*</span></label>
                        <input class="form-input" id="contact-subject" name="subject" type="text" placeholder="Contoh: Konsultasi website company profile" required minlength="3" maxlength="150" value="<?= e($values['subject']) ?>" data-field-input>
                        <p class="form-error" data-error-for="subject"><?= has_error($errors, 'subject') ? e(field_error($errors, 'subject')) : 'Masukkan subjek minimal 3 karakter.' ?></p>
                    </div>

                    <div class="sm:col-span-2" data-field class="<?= has_error($errors, 'message') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="contact-message">Message <span class="text-red-500">*</span></label>
                        <textarea class="form-textarea" id="contact-message" name="message" placeholder="Ceritakan kebutuhan, target waktu, dan kendala yang Anda hadapi." required minlength="20" maxlength="2000" data-field-input><?= e($values['message']) ?></textarea>
                        <p class="form-help">Minimal 20 karakter. Jangan kirim data sensitif.</p>
                        <p class="form-error" data-error-for="message"><?= has_error($errors, 'message') ? e(field_error($errors, 'message')) : 'Masukkan pesan minimal 20 karakter.' ?></p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-navy-500">Dengan mengirim pesan, Anda menyetujui penggunaan data untuk keperluan balasan.</p>
                    <button type="submit" class="btn-primary shrink-0">
                        Kirim pesan
                        <?= nexa_icon('send', 'h-4 w-4') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/app/views/layouts/public-footer.php'; ?>
