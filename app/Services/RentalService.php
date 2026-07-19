<?php
namespace App\Services;

use App\Repositories\RentalRepository;
use App\Core\DuplicateRecordException;

class RentalService {
    private RentalRepository $repo;

    public function __construct() {
        $this->repo = new RentalRepository();
    }

    public function getList(array $query): array {
        $keyword = trim($query['q'] ?? '');
        $page = max(1, (int)($query['page'] ?? 1));
        $perPage = 5; 
        
        $totalItems = $this->repo->countAll($keyword);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        return [
            'rentals' => $this->repo->getPaginated($keyword, $perPage, $offset),
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems
        ];
    }

    public function createRental(array $input): array {
        // Honeypot chống Bot spam
        if (!empty($input['website'])) {
            return ['success' => false, 'errors' => ['general' => 'Phát hiện Bot spam tự động!']];
        }

        $validation = $this->validateData($input);
        if (!empty($validation['errors'])) return ['success' => false, 'errors' => $validation['errors']];

        try {
            $this->repo->create($validation['values']);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['rental_code' => $e->getMessage()]];
        }
    }

    public function getRentalById(int $id): ?array {
        return $this->repo->findById($id);
    }

    public function updateRental(int $id, array $input): array {
        $validation = $this->validateData($input);
        if (!empty($validation['errors'])) return ['success' => false, 'errors' => $validation['errors']];

        try {
            $this->repo->update($id, $validation['values']);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['rental_code' => $e->getMessage()]];
        }
    }

    public function deleteRental(int $id): void {
        if ($id > 0) $this->repo->delete($id);
    }

    private function validateData(array $input): array {
        $errors = [];
        $rental_code = trim($input['rental_code'] ?? '');
        $customer_name = trim($input['customer_name'] ?? '');
        $equipment_name = trim($input['equipment_name'] ?? '');
        $total_amount = trim($input['total_amount'] ?? '0');
        $status = trim($input['status'] ?? 'pending');

        if ($rental_code === '') $errors['rental_code'] = 'Mã phiếu không được trống.';
        if ($customer_name === '') $errors['customer_name'] = 'Tên khách hàng không được trống.';
        if ($equipment_name === '') $errors['equipment_name'] = 'Tên thiết bị không được trống.';
        if (!is_numeric($total_amount) || $total_amount < 0) $errors['total_amount'] = 'Tổng tiền phải là số nguyên dương.';

        return ['errors' => $errors, 'values' => compact('rental_code', 'customer_name', 'equipment_name', 'total_amount', 'status')];
    }
}