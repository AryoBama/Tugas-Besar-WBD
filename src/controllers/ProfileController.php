<?php

namespace App\Controllers;

use App\Models\User;

class ProfileController {
    private $userModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->userModel = new User();
    }

    public function show() {
        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!$user) {
            $_SESSION['flash_error'] = "User tidak ditemukan";
            header('Location: /');
            exit;
        }

        // Pass user data to view
        require BASE_PATH . '/src/views/profile.php';
    }

    public function update()
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

        try {
            $name = $_POST['name'] ?? '';
            $address = $_POST['address'] ?? '';
            $referrer = $_SERVER['HTTP_REFERER'] ?? null;
            $url = parse_url($referrer);
            $isCheckout = isset($url['path']) && $url['path'] == '/checkout';

            // Prepare data to update - only include non-empty fields
            $updateData = [];
            
            if (!empty($name)) {
                $updateData['name'] = $name;
            }
            
            // For address, we check if it's explicitly set (even if empty string from checkout)
            if (isset($_POST['address'])) {
                $updateData['address'] = $address;
            }

            if (empty($updateData) && !$isCheckout) {
                throw new \Exception("Tidak ada data yang diubah", 400); 
            }

            $success = $this->userModel->updateProfile($_SESSION['user_id'], $updateData);

            if (!$success) {
                throw new \Exception("Gagal memperbarui profil di database", 500); 
            }

            // Update session username jika nama berubah
            if (!empty($name)) {
                $_SESSION['username'] = $name;
            }

            $response = [
                'status' => 'success',
                'message' => 'Profil berhasil diperbarui'
            ];

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            } else {
                $_SESSION['flash_message'] = $response['message'];
                header('Location: /profile');
                exit;
            }

        } catch (\Exception $e) {
            
            if ($e->getCode() !== 400) { 
                error_log("Profile update error: " . $e->getMessage());
            }

            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];

            if ($isAjax) {
                $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
                http_response_code($code);
                
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            } else {
                $_SESSION['flash_error'] = $response['message'];
                header('Location: /profile');
                exit;
            }
        }
    }
    
    public function getAddress() {
        try {
            $user = $this->userModel->findById($_SESSION['user_id']);
            
            if (!$user) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
                exit;
            }
            
            // Check if user has address
            if (!empty($user['address'])) {
                echo json_encode([
                    'success' => true,
                    'address' => $user['address'],
                    'user' => [
                        'name' => $user['name'],
                        'phone' => $user['phone'] ?? null
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Alamat belum diisi'
                ]);
            }
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }

    public function updateAddress() {
        try {
            $address = $_POST['address'] ?? '';
            
            // Validate input
            if (empty(trim($address))) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Alamat tidak boleh kosong']);
                exit;
            }
            
            // Update address in database
            $result = $this->userModel->updateProfile($_SESSION['user_id'], [
                'address' => trim($address)
            ]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Alamat berhasil diperbarui',
                    'address' => trim($address)
                ]);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Gagal memperbarui alamat']);
            }
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
    
    public function updatePassword() {
        try {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                http_response_code(400);
                echo json_encode(['error' => 'Semua field harus diisi']);
                exit;
            }

            if ($newPassword !== $confirmPassword) {
                http_response_code(400);
                echo json_encode(['error' => 'Password baru tidak cocok']);
                exit;
            }

            // Validate password strength
            if (strlen($newPassword) < 8) {
                http_response_code(400);
                echo json_encode(['error' => 'Password minimal 8 karakter']);
                exit;
            }

            if (!preg_match('/[A-Z]/', $newPassword)) {
                http_response_code(400);
                echo json_encode(['error' => 'Password harus mengandung huruf besar']);
                exit;
            }

            if (!preg_match('/[a-z]/', $newPassword)) {
                http_response_code(400);
                echo json_encode(['error' => 'Password harus mengandung huruf kecil']);
                exit;
            }

            if (!preg_match('/[0-9]/', $newPassword)) {
                http_response_code(400);
                echo json_encode(['error' => 'Password harus mengandung angka']);
                exit;
            }

            if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $newPassword)) {
                http_response_code(400);
                echo json_encode(['error' => 'Password harus mengandung simbol']);
                exit;
            }

            // Verify current password
            $user = $this->userModel->findById($_SESSION['user_id']);
            if (!password_verify($currentPassword, $user['password'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Password lama salah']);
                exit;
            }

            // Update password
            $success = $this->userModel->updatePassword($_SESSION['user_id'], $newPassword);
            
            if (!$success) {
                http_response_code(500);
                echo json_encode(['error' => 'Gagal memperbarui password']);
                exit;
            }

            // Clear session and redirect to login
            session_destroy();
            session_start();
            $_SESSION['flash_message'] = 'Password berhasil diperbarui. Silakan login kembali.';
            header('Location: /login');
            exit;

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
    }
}