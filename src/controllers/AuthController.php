<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Store;
use App\Core\Database;

class AuthController {
    
        private $db;

        public function __construct() {
            $this->db = Database::getConnection();
        }
    
        public function register() {
        if (getenv('APP_ENV') === 'development') {
            error_log("POST data: " . print_r($_POST, true));
        }

        // Validasi input
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $address = $_POST['address'] ?? '';
        $role = $_POST['role'] ?? 'BUYER';

        if (empty($email) || empty($password) || empty($name)) {
            $_SESSION['flash_error'] = "Harap isi semua field wajib!";
            header('Location: /register');
            exit;
        }

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = "Format email tidak valid!";
            header('Location: /register');
            exit;
        }

        // Validasi password strength
        if (strlen($password) < 8) {
            $_SESSION['flash_error'] = "Password minimal 8 karakter!";
            header('Location: /register');
            exit;
        }

        if (!preg_match('/[A-Z]/', $password)) {
            $_SESSION['flash_error'] = "Password harus mengandung huruf besar!";
            header('Location: /register');
            exit;
        }

        if (!preg_match('/[a-z]/', $password)) {
            $_SESSION['flash_error'] = "Password harus mengandung huruf kecil!";
            header('Location: /register');
            exit;
        }

        if (!preg_match('/[0-9]/', $password)) {
            $_SESSION['flash_error'] = "Password harus mengandung angka!";
            header('Location: /register');
            exit;
        }

        if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            $_SESSION['flash_error'] = "Password harus mengandung simbol!";
            header('Location: /register');
            exit;
        }

        // Validasi password confirmation
        if ($password !== $confirm_password) {
            $_SESSION['flash_error'] = "Password dan konfirmasi password tidak cocok!";
            header('Location: /register');
            exit;
        }

        try {
            $userModel = new User();
            
            // Cek apakah email sudah terdaftar
            if ($userModel->findByEmail($email)) {
                $_SESSION['flash_error'] = "Email sudah terdaftar!";
                header('Location: /register');
                exit;
            }

            // SELLER WAJIB memiliki data toko
            if ($role === 'SELLER') {
                $store_name = $_POST['store_name'] ?? '';
                $store_description = $_POST['store_description'] ?? '';
                $store_address = $_POST['store_address'] ?? ''; // Optional

                // Validasi: nama dan deskripsi wajib, alamat optional
                if (empty($store_name) || empty($store_description)) {
                    $_SESSION['flash_error'] = "Seller wajib mengisi nama dan deskripsi toko!";
                    header('Location: /register');
                    exit;
                }
                
                // Validasi: nama toko maksimal 100 karakter
                if (strlen($store_name) > 100) {
                    $_SESSION['flash_error'] = "Nama toko maksimal 100 karakter!";
                    header('Location: /register');
                    exit;
                }

                // Start transaction
                $this->db->beginTransaction();

                try {
                    $storeModel = new Store($this->db);

                    // Create user first dengan transaksi database
                    $userId = $userModel->create([
                        'email' => $email,
                        'password' => $password,
                        'role' => $role,
                        'name' => $name,
                        'address' => $address
                    ], $this->db);

                    if (!$userId) {
                        throw new \Exception("Gagal membuat user");
                    }

                    // Create store dengan transaksi database yang sama
                    $store = $storeModel->create([
                        'user_id' => $userId,
                        'store_name' => $store_name,
                        'description' => $store_description,
                        'address' => $store_address
                    ], $this->db);

                    if (!$store) {
                        throw new \Exception("Gagal membuat toko");
                    }

                    // Commit transaksi jika semua berhasil
                    $this->db->commit();

                    // Redirect to login with success message
                $_SESSION['flash_message'] = [
                    'type' => 'success', 
                    'message' => "Registrasi berhasil! Silakan login untuk melanjutkan."
                ];
                    header('Location: /login');
                    exit;

                } catch (\Exception $e) {
                    // Rollback transaksi jika terjadi error
                    $this->db->rollBack();
                    throw $e;
                }
            }
            
            // Jika user adalah buyer atau seller tanpa data toko, lakukan registrasi langsung
            $userId = $userModel->create([
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'name' => $name,
                'address' => $address
            ]);
            
            if ($userId) {
                                
                // Redirect ke login dengan pesan sukses
                $_SESSION['flash_message'] = [ "type" => 'success', "message" => "Registrasi berhasil! Silakan login untuk melanjutkan."];
                header('Location: /login');
                exit;
            } else {
                $_SESSION['flash_message'] = "Gagal melakukan registrasi";
                header('Location: /register');
                exit;
            }

        } catch (\Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            $_SESSION['flash_error'] = "Terjadi kesalahan saat registrasi";
            header('Location: /register');
            exit;
        }
    }

    public function registerStore() {
        if (!isset($_SESSION['temp_user_data'])) {
            $_SESSION['flash_error'] = "Harap lengkapi data user terlebih dahulu!";
            header('Location: /register');
            exit;
        }

        $store_name = $_POST['store_name'] ?? '';
        $store_description = $_POST['store_description'] ?? '';
        $store_address = $_POST['store_address'] ?? '';

        if (empty($store_name) || empty($store_description) || empty($store_address)) {
            $_SESSION['flash_error'] = "Harap isi semua data toko!";
            header('Location: /register/store');
            exit;
        }

        try {
            // Start transaction
            $this->db->beginTransaction();

            $userModel = new User();
            $storeModel = new Store($this->db);

            // Create user first dengan transaksi database
            $userId = $userModel->create([
                'email' => $_SESSION['temp_user_data']['email'],
                'password' => $_SESSION['temp_user_data']['password'],
                'role' => $_SESSION['temp_user_data']['role'],
                'name' => $_SESSION['temp_user_data']['name'],
                'address' => $_SESSION['temp_user_data']['address']
            ], $this->db);

            if (!$userId) {
                throw new \Exception("Gagal membuat user");
            }

            // Create store dengan transaksi database yang sama
            $store = $storeModel->create([
                'user_id' => $userId,
                'store_name' => $store_name,
                'description' => $store_description,
                'address' => $store_address
            ], $this->db);

            if (!$store) {
                throw new \Exception("Gagal membuat toko");
            }

            // Commit transaksi jika semua berhasil
            $this->db->commit();

            // Clear temporary data
            unset($_SESSION['temp_user_data']);

            // Redirect to login with success message
            $_SESSION['flash_message'] = [ "type" => 'success', "message" => "Registrasi berhasil! Silakan login untuk melanjutkan."];
            header('Location: /login');
            exit;

        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi error
            $this->db->rollBack();
            
            error_log("Store registration error: " . $e->getMessage());
            $_SESSION['flash_error'] = "Terjadi kesalahan saat registrasi toko dan user";
            // Redirect kembali ke form registrasi user
            header('Location: /register');
            exit;
        }
    }

    public function checkEmail() {
        // Set JSON response header
        header('Content-Type: application/json');
        
        // Get JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? '';
        
        if (empty($email)) {
            echo json_encode(['exists' => false]);
            exit;
        }
        
        try {
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            echo json_encode(['exists' => $user !== null]);
        } catch (\Exception $e) {
            error_log("Check email error: " . $e->getMessage());
            echo json_encode(['exists' => false, 'error' => true]);
        }
        exit;
    }

    public function logout() {
        // Hapus semua data session
        session_unset();
        session_destroy();
        
        // Start new session for flash message
        session_start();
        $_SESSION['flash_message'] = [ "type" => 'success', "message" => "Berhasil logout!"];

        
        // Redirect ke halaman home
        header('Location: /');
        exit;
    }

    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['flash_error'] = "Email dan password harus diisi!";
            header('Location: /login');
            exit;
        }

        try {
            $userModel = new User();
            $storeModel = new Store($this->db);
            $user = $userModel->findByEmail($email);
            if ($user['role'] == "SELLER"){
                $store = $storeModel->findByUserId($user['user_id']);
                $_SESSION['store_id'] = $store['store_id'];
            }

            if (!$user || !password_verify($password, $user['password'])) {
                // Simpan email di session untuk kembali ke password step
                $_SESSION['last_email'] = $email;
                $_SESSION['flash_error'] = "Email atau password salah!";
                header('Location: /login?error=invalid_password');
                exit;
            }

            // Set session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['name'];
            $_SESSION['last_activity'] = time();
            $_SESSION['flash_message'] = [
                'type' => 'success', 
                'message' => 'Login berhasil!'
            ];

            // Redirect sesuai role dengan parameter success
            if ($user['role'] === 'SELLER') {
                header('Location: /seller/dashboard?success=true');
            } else {
                header('Location: /?success=true');
            }
            exit;

        } catch (\Exception $e) {
            error_log("Login error: " . $e->getMessage());
            $_SESSION['flash_error'] = "Terjadi kesalahan saat login";
            header('Location: /login');
            exit;
        }
    }
}