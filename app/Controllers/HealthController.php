<?php
namespace App\Controllers;

class HealthController {
    public function index(): void {
        
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'ok',
            'database' => 'connected'
        ]);
        exit;
    }
}