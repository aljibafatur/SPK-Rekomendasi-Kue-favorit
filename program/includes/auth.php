<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_login() {
    return isset($_SESSION['user_id']);
}

function get_role() {
    return $_SESSION['role'] ?? null;
}

// Wajib login, redirect ke login.php kalau belum
function require_login() {
    if (!is_login()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

// Wajib login dengan role tertentu ('penjual' atau 'pembeli')
function require_role($role) {
    require_login();
    if (get_role() !== $role) {
        header('Location: ' . BASE_URL . '/login.php?err=akses_ditolak');
        exit;
    }
}
