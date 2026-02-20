<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function is_logged_in() {
    return isset($_SESSION['user_id']);
}
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
function is_guru() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'guru';
}
function is_siswa() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'siswa';
}
function require_admin() {
    if (!is_admin()) {
        http_response_code(403);
        echo "Forbidden: requires admin";
        exit;
    }
}
function get_role_label($role) {
    $labels = ['admin' => 'Admin', 'guru' => 'Guru', 'siswa' => 'Siswa'];
    return $labels[$role] ?? ucfirst($role);
}
