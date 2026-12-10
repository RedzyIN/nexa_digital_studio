<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
require BASE_PATH . '/app/Support/validation.php';

if (Auth::check()) {
    redirect('index.php');
}

$email = '';
$errors = [];
$loginFailed = false;

if (is_post()) {
    require_csrf();

    $email = post_string('email');
    $password = post_raw('password');
    $errors = validate_login_input(['email' => $email, 'password' => $password]);

    if ($errors === [] && Auth::attempt($email, $password)) {
        flash_set('success', 'Selamat datang, ' . (Auth::user()['full_name'] ?? 'Admin') . '.');
        redirect('index.php');
    }

    if ($errors === []) {
        $loginFailed = true;
    }
}

$flashSuccess = flash_get('success');
$flashError = flash_get('error');

require dirname(__DIR__, 2) . '/app/views/components/icon.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Nexa Digital Studio</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="../assets/images/favicon.png" type="image/png">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="min-h-screen bg-navy-950 lg:bg-navy-50">
<div class="grid min-h-screen lg:grid-cols-2">

    <aside class="relative hidden overflow-hidden bg-navy-950 px-10 py-12 lg:flex lg:flex-col lg:justify-between">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-accent-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 h-80 w-80 rounded-full bg-navy-600/40 blur-3xl"></div>

        <div class="relative">
            <?php $brandHref = '../index.php'; $brandVariant = 'light'; require dirname(__DIR__, 2) . '/app/views/components/brand.php'; ?>
        </div>

        <div class="relative max-w-md">
            <h1 class="text-3xl font-semibold leading-tight text-white">Kelola konten website dari satu tempat.</h1>
            <p class="mt-4 text-sm leading-relaxed text-navy-300">
                Panel admin Nexa Digital Studio menyiapkan pengelolaan layanan, portofolio, FAQ, dan pesan kontak dalam satu tampilan yang konsisten.
            </p>

            <ul class="mt-8 space-y-3 text-sm text-navy-200">
                <?php foreach (['Kelola layanan dan portofolio', 'Atur FAQ yang tampil di homepage', 'Baca dan tindak lanjuti pesan kontak'] as $point): ?>
                    <li class="flex items-center gap-3">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/10 text-accent-300">
                            <?= nexa_icon('check', 'h-3.5 w-3.5') ?>
                        </span>
                        <?= $point ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <p class="relative text-xs text-navy-400">Website portofolio Nexa Digital Studio. Data di panel ini tersimpan di database.</p>
    </aside>

    <main class="flex items-center justify-center bg-white px-4 py-12 sm:px-8">
        <div class="w-full max-w-md">
            <div class="lg:hidden">
                <?php $brandHref = '../index.php'; $brandVariant = 'dark'; require dirname(__DIR__, 2) . '/app/views/components/brand.php'; ?>
            </div>

            <div class="mt-8 lg:mt-0">
                <span class="badge-info">Admin panel</span>
                <h1 class="mt-4 text-2xl font-semibold text-navy-950 sm:text-3xl">Masuk ke dashboard</h1>
                <p class="mt-2 text-sm text-navy-600">Gunakan email dan password akun admin Anda.</p>
            </div>

            <?php if ($flashSuccess !== null): ?>
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-relaxed text-emerald-800" role="status">
                    <?= nexa_icon('check-circle', 'mt-0.5 h-4 w-4 shrink-0') ?>
                    <p><?= e($flashSuccess) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($flashError !== null): ?>
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-800" role="alert">
                    <?= e($flashError) ?>
                </div>
            <?php endif; ?>

            <?php if ($loginFailed): ?>
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-700" role="alert">
                    Email atau password salah. Periksa kembali lalu coba lagi.
                </div>
            <?php endif; ?>

            <form class="mt-8 space-y-5" id="login-form" method="post" action="login.php" novalidate data-validate-form>
                <?= Csrf::field() ?>
                <div data-field class="<?= has_error($errors, 'email') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="login-email">Email</label>
                    <input class="form-input" id="login-email" name="email" type="email" autocomplete="username" placeholder="admin@nexadigital.example" required value="<?= e($email) ?>" data-field-input>
                    <p class="form-error"><?= has_error($errors, 'email') ? e(field_error($errors, 'email')) : 'Masukkan alamat email yang valid.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'password') ? 'field-invalid' : '' ?>">
                    <div class="flex items-center justify-between">
                        <label class="form-label" for="login-password">Password</label>
                        <span class="mb-2 text-xs text-navy-500">Minimal 8 karakter</span>
                    </div>
                    <div class="relative">
                        <input class="form-input pr-12" id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required minlength="8" data-field-input>
                        <button type="button" class="absolute right-1 top-1 inline-flex h-10 w-10 items-center justify-center rounded-lg text-navy-500 transition hover:bg-navy-50 hover:text-navy-900" data-password-toggle="login-password" aria-label="Tampilkan password">
                            <?= nexa_icon('eye', 'h-5 w-5') ?>
                        </button>
                    </div>
                    <p class="form-error"><?= has_error($errors, 'password') ? e(field_error($errors, 'password')) : 'Masukkan password Anda.' ?></p>
                </div>

                <label class="flex items-center gap-2.5 text-sm text-navy-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-navy-300 text-accent-600 focus:ring-accent-500">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn-primary w-full">
                    Masuk ke dashboard
                    <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                </button>
            </form>

            <p class="mt-4 rounded-xl bg-navy-50 px-4 py-3 text-xs leading-relaxed text-navy-500">
                Akun admin dibuat melalui <code class="font-semibold">scripts/create_admin.php</code>. Tidak ada registrasi publik.
            </p>

            <div class="mt-6 flex items-center justify-between text-sm">
                <a href="../index.php" class="inline-flex items-center gap-1.5 font-semibold text-navy-600 transition hover:text-navy-950">
                    <?= nexa_icon('arrow-right', 'h-4 w-4 rotate-180') ?>
                    Kembali ke situs
                </a>
                <a href="../contact.php" class="font-semibold text-accent-700 transition hover:text-accent-800">Butuh bantuan?</a>
            </div>
        </div>
    </main>
</div>

<script src="../assets/js/ui.js"></script>
</body>
</html>
