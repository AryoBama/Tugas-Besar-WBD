<?php

namespace App\Middlewares;

class RoleMiddleware {
    public static function handle($requiredRole) {
        // Pastikan AuthMiddleware sudah dijalankan terlebih dahulu
        AuthMiddleware::handle();

        // Check if user has the required role
        if ($_SESSION['role'] !== $requiredRole) {
            $_SESSION['flash_error'] = "Anda tidak memiliki akses ke halaman ini";
            
            // Redirect based on user's role
            if ($_SESSION['role'] === 'SELLER') {
                header('Location: /seller/dashboard');
            } else {
                header('Location: /');
            }
            exit;
        }
    }
}
