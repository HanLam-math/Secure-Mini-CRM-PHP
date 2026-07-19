<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {
    public static function connect(array $config): PDO {
        try {
            $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";
            return new PDO($dsn, $config['username'], $config['password'], [
                // Bật chế độ báo lỗi exception để dễ debug [cite: 374, 480]
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // Lấy dữ liệu dưới dạng mảng (Array) [cite: 374, 481]
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Bắt buộc False để chống SQL Injection [cite: 482, 855-856]
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            // Production safe error: Không hiện stack trace hay tên DB cho user thấy [cite: 865, 983, 1034]
            die("Lỗi kết nối cơ sở dữ liệu. Vui lòng kiểm tra lại XAMPP hoặc file config/database.php.");
        }
    }
}