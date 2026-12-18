<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}

define('BATAS_SESSION', 900); // 15 menit tanpa aktivitas

if (isset($_SESSION['id_pengguna'])) {
    if (isset($_SESSION['aktivitas']) && (time() - $_SESSION['aktivitas']) > BATAS_SESSION) {
        $_SESSION = [];
        session_regenerate_id(true);
        session_destroy();
        header('Location: login.php?timeout=1');
        exit;
    }
    $_SESSION['aktivitas'] = time();
}

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

function wajib_login() {
    if (empty($_SESSION['id_pengguna'])) {
        header('Location: login.php');
        exit;
    }
}
