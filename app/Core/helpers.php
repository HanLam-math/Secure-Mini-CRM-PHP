<?php

// Chống hack XSS (Hiển thị dữ liệu an toàn)
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Chuyển trang (Dùng cho PRG Pattern chống submit trùng)
function redirect(string $path): void {
    header("Location: {$path}");
    exit;
}

// Tạo thông báo tạm thời (Flash message)
function flash(string $key, string $message): void {
    $_SESSION['flash'][$key] = $message;
}

// Lấy thông báo tạm thời
function get_flash(string $key): ?string {
    if (empty($_SESSION['flash'][$key])) return null;
    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}

// Giữ lại dữ liệu cũ khi nhập form bị lỗi
function old(string $key, string $default = ''): string {
    return isset($_SESSION['old'][$key]) ? e($_SESSION['old'][$key]) : e($default);
}

// Hàm gộp giao diện (View + Layout)
function render(string $view, array $data = [], string $layout = 'layouts/main'): void {
    extract($data);
    ob_start();
    require __DIR__ . '/../../views/' . $view . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../../views/' . $layout . '.php';
}

// Bắt buộc đăng nhập
function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('/login');
    }
}

// Phân quyền Admin
function require_admin(): void {
    require_login();
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        die("403 Forbidden: Chỉ Admin mới có quyền thực hiện thao tác này.");
    }
}

// Class chuyên dụng bắt lỗi trùng lặp dữ liệu trong DB
class DuplicateRecordException extends Exception {}