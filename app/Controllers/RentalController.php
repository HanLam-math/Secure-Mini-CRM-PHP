<?php
namespace App\Controllers;
use App\Services\RentalService;

class RentalController {
    private RentalService $service;

    public function __construct() {
        $this->service = new RentalService();
    }

    public function index(): void {
        require_login();
        $data = $this->service->getList($_GET);
        render('rentals/index', ['title' => 'Quản lý Phiếu Thuê'] + $data);
    }

    public function create(): void {
        require_login();
        render('rentals/create', ['title' => 'Thêm Phiếu Thuê', 'errors' => []]);
    }

    public function store(): void {
        require_login();
        $_SESSION['old'] = $_POST;
        $result = $this->service->createRental($_POST);
        
        if (!$result['success']) {
            render('rentals/create', ['title' => 'Thêm Phiếu Thuê', 'errors' => $result['errors']]);
            return;
        }

        unset($_SESSION['old']);
        flash('success', 'Thêm phiếu thuê thành công!');
        redirect('/rentals');
    }

    public function edit(): void {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $rental = $this->service->getRentalById($id);

        if (!$rental) {
            flash('error', 'Không tìm thấy phiếu thuê!');
            redirect('/rentals');
        }
        render('rentals/edit', ['title' => 'Sửa Phiếu Thuê', 'rental' => $rental, 'errors' => []]);
    }

    public function update(): void {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->updateRental($id, $_POST);
        
        if (!$result['success']) {
            $rental = $this->service->getRentalById($id);
            render('rentals/edit', ['title' => 'Sửa Phiếu Thuê', 'rental' => array_merge($rental, $_POST), 'errors' => $result['errors']]);
            return;
        }

        flash('success', 'Cập nhật phiếu thuê thành công!');
        redirect('/rentals');
    }

    public function delete(): void {
        require_admin(); // Chỉ ADMIN mới được xóa
        $id = (int)($_POST['id'] ?? 0);
        $this->service->deleteRental($id);
        flash('success', 'Đã xóa phiếu thuê thành công!');
        redirect('/rentals');
    }
}