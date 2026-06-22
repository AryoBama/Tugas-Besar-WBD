<?php

namespace App\Middlewares;

class AuthMiddleware {
    public static function handle() {
        // Start session if not started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in
        if (!isset($_SESSION['user_id']) and $_SERVER['REQUEST_URI'] !== '/') {
            $_SESSION['flash_error'] = "Silakan login terlebih dahulu";
            header('Location: /');
            exit;
        }

        // Check last activity time
        if (isset($_SESSION['last_activity'])) {
            $inactive = 600; // 10 minutes in seconds
            $session_life = time() - $_SESSION['last_activity'];

            if ($session_life > $inactive) {
                // Destroy session
                session_unset();
                session_destroy();
                
                // Start new session for flash message
                session_start();
                $_SESSION['flash_error'] = "Sesi anda telah berakhir. Silakan login kembali";
                header('Location: /login');
                exit;
            }
        }

        // Update last activity time
        $_SESSION['last_activity'] = time();
    }
}
