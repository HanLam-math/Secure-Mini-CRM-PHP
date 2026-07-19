<?php
namespace App\Services;

use App\Repositories\RenterRepository;
use App\Core\DuplicateRecordException;

class RenterService {
    private RenterRepository $repo;

    public function __construct() {
        $this->repo = new RenterRepository();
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
            'renters' => $this->repo->getPaginated($keyword, $perPage, $offset),
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems
        ];
    }

    public function createRenter(array $input): array {
        if (!empty($input['website'])) {
            return ['success' => false, 'errors' => ['general' => 'Phát hiện hành vi spam từ Bot tự động!']];
        }

        $validation = $this->validateData($input);
        if (!empty($validation['errors'])) return ['success' => false, 'errors' => $validation['errors']];

        try {
            $this->repo->create(['name' => $validation['values']['name'], 'email' => $validation['values']['email'], 'phone' => $validation['values']['phone']]);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => $e->getMessage()]];
        }
    }

    public function getRenterById(int $id): ?array {
        return $this->repo->findById($id);
    }

    public function updateRenter(int $id, array $input): array {
        $validation = $this->validateData($input);
        if (!empty($validation['errors'])) return ['success' => false, 'errors' => $validation['errors']];

        try {
            $this->repo->update($id, $validation['values']);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => $e->getMessage()]];
        }
    }

    public function deleteRenter(int $id): void {
        if ($id > 0) $this->repo->delete($id);
    }

    private function validateData(array $input): array {
        $errors = [];
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $status = trim($input['status'] ?? 'new');
        $note = trim($input['note'] ?? '');

        if ($name === '') $errors['name'] = 'Tên không được để trống.';
        if ($email === '') $errors['email'] = 'Email không được để trống.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email không đúng định dạng.';

        return ['errors' => $errors, 'values' => compact('name', 'email', 'phone', 'status', 'note')];
    }
}