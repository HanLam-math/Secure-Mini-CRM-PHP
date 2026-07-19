<?php
namespace App\Controllers;
use App\Services\RenterService;

class RenterController {
    private RenterService $service;

    public function __construct() {
        $this->service = new RenterService();
    }

    public function index(): void {
        require_login();
        $data = $this->service->getList($_GET);
        render('renters/index', ['title' => 'Quản lý Khách Thuê'] + $data);
    }

    public function create(): void {
        require_login();
        render('renters/create', ['title' => 'Thêm Mới Khách Thuê', 'errors' => []]);
    }

    public function store(): void {
        require_login();
        $_SESSION['old'] = $_POST;
        $result = $this->service->createRenter($_POST);
        
        if (!$result['success']) {
            render('renters/create', ['title' => 'Thêm Mới Khách Thuê', 'errors' => $result['errors']]);
            return;
        }

        unset($_SESSION['old']);
        flash('success', 'Thêm mới khách thuê thành công!');
        redirect('/renters');
    }

    public function edit(): void {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $renter = $this->service->getRenterById($id);

        if (!$renter) {
            flash('error', 'Không tìm thấy khách thuê!');
            redirect('/renters');
        }
        render('renters/edit', ['title' => 'Sửa Khách Thuê', 'renter' => $renter, 'errors' => []]);
    }

    public function update(): void {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->updateRenter($id, $_POST);
        
        if (!$result['success']) {
            $renter = $this->service->getRenterById($id);
            render('renters/edit', ['title' => 'Sửa Khách Thuê', 'renter' => array_merge($renter, $_POST), 'errors' => $result['errors']]);
            return;
        }

        flash('success', 'Cập nhật thành công!');
        redirect('/renters');
    }

    public function delete(): void {
        require_admin(); 
        $id = (int)($_POST['id'] ?? 0);
        $this->service->deleteRenter($id);
        flash('success', 'Đã xóa khách thuê thành công!');
        redirect('/renters');
    }
}