<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';

if (!is_post()) {
    redirect('index.php');
}

require_csrf();
Auth::logout();

flash_set('success', 'Anda sudah keluar dari panel admin.');
redirect('login.php');
