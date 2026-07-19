<?php
namespace App\Controllers;
use App\Repositories\UserRepository;

class AuthController {
    private UserRepository $userRepo;

    public function __construct() {
        $this->userRepo = new UserRepository();
    }

    // Hiển thị form đăng nhập (GET)
    public function login(): void {
        if (isset($_SESSION['user_id'])) redirect('/dashboard');
        render('auth/login', ['title' => 'Đăng nhập CRM']);
    }

    // Xử lý dữ liệu khi bấm nút Đăng nhập (POST)
    public function handleLogin(): void {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userRepo->findActiveByEmail($email);

        // Kỹ thuật bảo mật: Không nói rõ sai email hay sai mật khẩu
        if (!$user || !password_verify($password, $user['password_hash'])) {
            flash('error', 'Email hoặc mật khẩu không chính xác!');
            redirect('/login');
        }

        // TÍNH NĂNG BẮT BUỘC: Tạo lại ID phiên để chống hack Session Fixation
        session_regenerate_id(true); 

        // Lưu thông tin vào Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role']; // Phân quyền Admin
        
        flash('success', 'Đăng nhập thành công!');
        redirect('/dashboard');
    }

    // Xử lý Đăng xuất
    public function logout(): void {
        // TÍNH NĂNG BẮT BUỘC: Logout sạch
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/login');
    }
}