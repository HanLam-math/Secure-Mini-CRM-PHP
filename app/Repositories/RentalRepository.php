<?php
namespace App\Repositories;

use App\Core\Database;
use App\Core\DuplicateRecordException;
use PDO;
use PDOException;

class RentalRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect(require __DIR__ . '/../../config/database.php');
    }

    public function countAll(string $keyword = ''): int {
        $sql = "SELECT COUNT(*) AS total FROM rentals WHERE deleted_at IS NULL";
        $params = [];
        if ($keyword !== '') {
            $sql .= " AND (rental_code LIKE :kw1 OR customer_name LIKE :kw2 OR equipment_name LIKE :kw3)";
            $params['kw1'] = '%' . $keyword . '%';
            $params['kw2'] = '%' . $keyword . '%';
            $params['kw3'] = '%' . $keyword . '%';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)($stmt->fetch()['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset): array {
        $sql = "SELECT * FROM rentals WHERE deleted_at IS NULL";
        $params = [];
        if ($keyword !== '') {
            $sql .= " AND (rental_code LIKE :kw1 OR customer_name LIKE :kw2 OR equipment_name LIKE :kw3)";
            $params['kw1'] = '%' . $keyword . '%';
            $params['kw2'] = '%' . $keyword . '%';
            $params['kw3'] = '%' . $keyword . '%';
        }
        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO rentals (rental_code, customer_name, equipment_name, total_amount, status) VALUES (:rental_code, :customer_name, :equipment_name, :total_amount, :status)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException("Mã phiếu thuê này đã tồn tại trên hệ thống.");
            }
            throw $e;
        }
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM rentals WHERE id = :id AND deleted_at IS NULL LIMIT 1");
        $stmt->execute(['id' => $id]);
        $rental = $stmt->fetch();
        return $rental ?: null;
    }

    public function update(int $id, array $data): bool {
        $data['id'] = $id;
        $sql = "UPDATE rentals SET rental_code = :rental_code, customer_name = :customer_name, equipment_name = :equipment_name, total_amount = :total_amount, status = :status WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException("Mã phiếu thuê này đã bị trùng.");
            }
            throw $e;
        }
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("UPDATE rentals SET deleted_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}