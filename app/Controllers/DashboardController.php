<?php
namespace App\Controllers;

class DashboardController {
    public function index(): void {
        // TÍNH NĂNG BẮT BUỘC: Yêu cầu đăng nhập mới được xem trang này
        require_login(); 
        
        render('dashboard/index', ['title' => 'Tổng quan Hệ thống CRM']);
    }
}