<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../' . str_replace(['App\\', '\\'], ['app/', '/'], $class) . '.php';
    if (file_exists($path)) require_once $path;
});

require_once __DIR__ . '/../app/Core/helpers.php';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

use App\Core\Router;
use App\Controllers\DashboardController;
use App\Controllers\AuthController;
use App\Controllers\RenterController;
use App\Controllers\RentalController;
use App\Controllers\HealthController;

$router = new Router();

// 1. Authentication & Dashboard
$router->get('/', [AuthController::class, 'login']); 
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'handleLogin']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/dashboard', [DashboardController::class, 'index']);

// 2. Module Khách Thuê (Renters)
$router->get('/renters', [RenterController::class, 'index']); 
$router->get('/renters/create', [RenterController::class, 'create']); 
$router->post('/renters/store', [RenterController::class, 'store']); 
$router->get('/renters/edit', [RenterController::class, 'edit']); 
$router->post('/renters/update', [RenterController::class, 'update']); 
$router->post('/renters/delete', [RenterController::class, 'delete']); 

// 3. Module Phiếu Thuê (Rentals)
$router->get('/rentals', [RentalController::class, 'index']);
$router->get('/rentals/create', [RentalController::class, 'create']); 
$router->post('/rentals/store', [RentalController::class, 'store']); 
$router->get('/rentals/edit', [RentalController::class, 'edit']); 
$router->post('/rentals/update', [RentalController::class, 'update']); 
$router->post('/rentals/delete', [RentalController::class, 'delete']); 

// 4. API Health Check (Kiểm tra sức khỏe hệ thống)
$router->get('/health', [HealthController::class, 'index']);

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$router->dispatch($method, $path);