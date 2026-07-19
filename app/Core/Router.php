<?php
namespace App\Core;

class Router {
    private array $routes = [];

    // Lấy giao diện (GET)
    public function get(string $path, array $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    // Gửi dữ liệu (POST)
    public function post(string $path, array $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

    // Xử lý luồng đi
    public function dispatch(string $method, string $path): void {
        // Kiểm tra Route có tồn tại không (Chống lỗi 404/405 theo yêu cầu thầy Tuấn)
        if (!isset($this->routes['GET'][$path]) && !isset($this->routes['POST'][$path])) {
            http_response_code(404);
            die("404 Not Found: Đường dẫn không tồn tại.");
        }

        if (!isset($this->routes[$method][$path])) {
            http_response_code(405);
            die("405 Method Not Allowed: Sai phương thức HTTP.");
        }
        
        [$class, $action] = $this->routes[$method][$path];
        $controller = new $class();
        $controller->$action();
    }
}