<?php

function is_logged_in(): bool {
    return isset($_SESSION['patient_id']);
}if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['HTTP_HOST'] === 'localhost') {
    define('BASE_URL', '/medical-management-system');
} else {
    define('BASE_URL', '');
}

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . BASE_URL . $path);
    exit;
}

function require_login(): void {
    if (!is_logged_in()) {
        set_flash('Please log in to continue.', 'warning');
        redirect('/login.php');
    }
}
function set_flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function get_flash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf_token'] ?? '';
    if (!$sent || !hash_equals($_SESSION['csrf_token'] ?? '', $sent)) {
        http_response_code(419);
        exit('Invalid form token. Refresh the page and try again.');
    }
}
function is_admin(): bool {
    return !empty($_SESSION['is_admin']);
}
function require_admin(): void {
    if (!is_admin()) {
        set_flash('Admin login required.', 'warning');
        redirect('/admin/login.php');
    }
}
