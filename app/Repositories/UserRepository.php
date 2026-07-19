<?php
namespace App\Repositories;
use App\Core\Database;
use PDO;

class UserRepository {
    private PDO $db;

    public function __construct() {
        // Gọi file config kết nối CSDL
        $config = require __DIR__ . '/../../config/database.php';
        $this->db = Database::connect($config);
    }

    public function findActiveByEmail(string $email): ?array {
        // Dùng Prepared Statement để chống SQL Injection
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email AND status = 'active' LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}