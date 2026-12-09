<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
require BASE_PATH . '/app/Support/validation.php';

Auth::requireLogin();

$faqId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$faq = $faqId > 0 ? FaqRepository::find($faqId) : null;

if ($faqId > 0 && $faq === null) {
    flash_set('error', 'FAQ tidak ditemukan.');
    redirect('faq.php');
}

$isEdit = $faq !== null;
$errors = [];
$values = [
    'question' => (string) ($faq['question'] ?? ''),
    'answer' => (string) ($faq['answer'] ?? ''),
    'status' => (string) ($faq['status'] ?? 'draft'),
    'sort_order' => (string) ($faq['sort_order'] ?? '0'),
];

if (is_post()) {
    require_csrf();

    $values = [
        'question' => post_string('question'),
        'answer' => post_string('answer'),
        'status' => post_string('status'),
        'sort_order' => post_string('sort_order'),
    ];

    $errors = validate_faq_input($values);

    if ($errors === []) {
        $data = [
            'question' => $values['question'],
            'answer' => $values['answer'],
            'status' => $values['status'],
            'sort_order' => (int) $values['sort_order'],
        ];

        if ($isEdit) {
            FaqRepository::update((int) $faq['id'], $data);
            flash_set('success', 'FAQ sudah diperbarui.');
        } else {
            FaqRepository::create($data);
            flash_set('success', 'FAQ baru sudah ditambahkan.');
        }

        redirect('faq.php');
    }
}

$formTitle = $isEdit ? 'Ubah FAQ' : 'Tambah FAQ';

$adminPage = 'faq';
$adminTitle = $formTitle;
$adminDescription = 'Tulis pertanyaan dan jawaban dalam teks biasa. HTML tidak ditampilkan.';
$unreadMessages = MessageRepository::countNew();

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<form class="grid gap-6 xl:grid-cols-3" method="post" action="faq-form.php<?= $isEdit ? '?id=' . (int) $faq['id'] : '' ?>" novalidate data-validate-form>
    <?= Csrf::field() ?>
    <div class="card space-y-5 p-5 sm:p-6 xl:col-span-2">
        <h2 class="text-base font-semibold text-navy-950">Detail FAQ</h2>

        <div data-field class="<?= has_error($errors, 'question') ? 'field-invalid' : '' ?>">
            <label class="form-label" for="faq-question">Pertanyaan</label>
            <input class="form-input" id="faq-question" name="question" type="text" required minlength="5" maxlength="255" value="<?= e($values['question']) ?>" placeholder="Contoh: Berapa lama proses pembuatan website?" data-field-input>
            <p class="form-error"><?= has_error($errors, 'question') ? e(field_error($errors, 'question')) : 'Masukkan pertanyaan minimal 5 karakter.' ?></p>
        </div>

        <div data-field class="<?= has_error($errors, 'answer') ? 'field-invalid' : '' ?>">
            <label class="form-label" for="faq-answer">Jawaban</label>
            <textarea class="form-textarea min-h-[220px]" id="faq-answer" name="answer" required minlength="20" placeholder="Tulis jawaban yang jelas dan ringkas." data-field-input><?= e($values['answer']) ?></textarea>
            <p class="form-error"><?= has_error($errors, 'answer') ? e(field_error($errors, 'answer')) : 'Masukkan jawaban minimal 20 karakter.' ?></p>
        </div>
    </div>

    <div class="space-y-6">
        <section class="card p-5 sm:p-6">
            <h2 class="text-base font-semibold text-navy-950">Publikasi</h2>

            <div class="mt-5 space-y-5">
                <div data-field class="<?= has_error($errors, 'status') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="faq-status">Status</label>
                    <select class="form-select" id="faq-status" name="status" data-field-input>
                        <option value="draft" <?= $values['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $values['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                    <p class="form-help">FAQ published tampil di halaman FAQ dan beranda.</p>
                    <p class="form-error"><?= has_error($errors, 'status') ? e(field_error($errors, 'status')) : 'Pilih status yang valid.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'sort_order') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="faq-sort-order">Urutan tampil</label>
                    <input class="form-input" id="faq-sort-order" name="sort_order" type="number" min="0" max="999" value="<?= e($values['sort_order']) ?>" data-field-input>
                    <p class="form-help">Angka lebih kecil tampil lebih dahulu.</p>
                    <p class="form-error"><?= has_error($errors, 'sort_order') ? e(field_error($errors, 'sort_order')) : 'Urutan harus antara 0 dan 999.' ?></p>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-2">
                <button type="submit" class="btn-primary w-full">
                    <?= nexa_icon('check', 'h-4 w-4') ?>
                    Simpan FAQ
                </button>
                <a href="faq.php" class="btn-ghost w-full">Batal</a>
            </div>
        </section>
    </div>
</form>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
