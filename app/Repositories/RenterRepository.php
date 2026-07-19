<?php
namespace App\Repositories;

use App\Core\Database;
use App\Core\DuplicateRecordException;
use PDO;
use PDOException;

class RenterRepository {
    private PDO $db;

    public function __construct() {
        $config = require __DIR__ . '/../../config/database.php';
        $this->db = Database::connect($config);
    }

    public function countAll(string $keyword = ''): int {
        $sql = "SELECT COUNT(*) AS total FROM renters WHERE deleted_at IS NULL";
        $params = [];
        if ($keyword !== '') {
            $sql .= " AND (name LIKE :keyword OR email LIKE :keyword OR phone LIKE :keyword)";
            $params['keyword'] = '%' . $keyword . '%';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)($stmt->fetch()['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset): array {
        $sql = "SELECT * FROM renters WHERE deleted_at IS NULL";
        $params = [];
        if ($keyword !== '') {
            $sql .= " AND (name LIKE :keyword OR email LIKE :keyword OR phone LIKE :keyword)";
            $params['keyword'] = '%' . $keyword . '%';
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
        $sql = "INSERT INTO renters (name, email, phone) VALUES (:name, :email, :phone)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException("Email này đã có người đăng ký.");
            }
            throw $e;
        }
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM renters WHERE id = :id AND deleted_at IS NULL LIMIT 1");
        $stmt->execute(['id' => $id]);
        $renter = $stmt->fetch();
        return $renter ?: null;
    }

    public function update(int $id, array $data): bool {
        $data['id'] = $id;
        $sql = "UPDATE renters SET name = :name, email = :email, phone = :phone, status = :status, note = :note WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException("Email này đã trùng với người khác.");
            }
            throw $e;
        }
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("UPDATE renters SET deleted_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}