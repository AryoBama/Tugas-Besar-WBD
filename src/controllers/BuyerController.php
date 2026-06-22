<?php

namespace App\Controllers;

use App\Core\Database;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;

class BuyerController
{
    private $db;
    private $userModel;
    private $orderModel;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->userModel = new User($this->db);
        $this->orderModel = new Order($this->db);
    }

   
    public function index()
    {
        if (isset($_SESSION['role']) and $_SESSION['role'] == 'SELLER') {
            header('Location: /seller/dashboard');
            exit;
        }
        try {
            $productModel = new Product($this->db);
            $categoryModel = new Category($this->db);

            $categories = $categoryModel->getAll();

            $search = $_GET['q'] ?? '';
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 12;

            $allowedPerPage = [4, 8, 12, 20];
            if (!in_array($perPage, $allowedPerPage)) {
                $perPage = 12;
            }
            $categoryIds = null;
            
            if (isset($_GET['categories']) && $_GET['categories'] !== '') {
                $categoryIds = array_map('intval', explode(',', $_GET['categories']));
                $categoryIds = array_filter($categoryIds, function($id) { return $id > 0; });
                if (empty($categoryIds)) $categoryIds = null;
            }
            
            elseif (isset($_GET['category']) && $_GET['category'] !== '') {
                $singleCategory = (int)$_GET['category'];
                if ($singleCategory > 0) {
                    $categoryIds = [$singleCategory]; // Convert ke array
                }
            }
            $minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? max(0, (int)$_GET['min_price']) : null;
            $maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? max(0, (int)$_GET['max_price']) : null;

            // Sort
            $sort = $_GET['sort'] ?? 'latest';
            $sortBy = 'created_at_desc';
            $sortOrder = 'DESC';
            switch ($sort) {
                case 'price-low':
                    $sortBy = 'price_asc';
                    $sortOrder = 'ASC';
                    break;
                case 'price-high':
                    $sortBy = 'price_desc';
                    $sortOrder = 'DESC';
                    break;
                case 'latest':
                default:
                    $sortBy = 'created_at_desc';
                    $sortOrder = 'DESC';
                    break;
            }
            $filters = [
                'search' => $search,
                'category_ids' => $categoryIds, 
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort_by' => $sortBy,
                'sort_order' => $sortOrder
            ];

       
            $result = $productModel->paginate($page, $perPage, $filters);
            

            $productsData = $result['data'] ?? $result['products'] ?? [];
            $totalItems = $result['total_items'] ?? $result['total'] ?? count($productsData);
            $currentPage = $result['current_page'] ?? $result['page'] ?? $page;
            $totalPages = $result['total_pages'] ?? ceil($totalItems / $perPage);
            
            $products = array_map(function($product) {
                return [
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'price' => $product['price'],
                    'stock' => $product['stock'] ?? 0,
                    'image_url' => $product['main_image_path'],
                    'rating' => 4.5,
                    'sold' => rand(10, 1000),
                    'store_name' => $product['store_name'] ?? 'Official Store',
                    'out_of_stock' => ($product['stock'] ?? 0) == 0,
                    'price_formatted' => 'Rp ' . number_format($product['price'], 0, ',', '.')
                ];
            }, $productsData);

            // Pagination data
            $pagination = [
                'current' => $currentPage,
                'total' => $totalPages,
                'items' => $totalItems,
                'per_page' => $perPage
            ];

            // Page title
            $pageTitle = 'Nimonspedia';

            // Load view
            require BASE_PATH . '/src/views/buyer/home.php';

        } catch (\Exception $e) {
            error_log("Error in BuyerController::index: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            $categories = [];
            $products = [];
            $pagination = ['current' => 1, 'total' => 1, 'items' => 0];
            $pageTitle = 'Belanja Online';
            
            require BASE_PATH . '/src/views/buyer/home.php';
        }
    }

    public function cart()
    {
        header('Location: /cart');
        exit;
    }

    public function profile()
    {
        echo "Profile page - Coming soon!";
    }

    public function showProfile() {
        error_log('Session data: ' . print_r($_SESSION, true));

        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!$user) {
            $_SESSION['flash_error'] = "User tidak ditemukan";
            header('Location: /');
            exit;
        }

        // Debug: Print user data
        error_log('User data: ' . print_r($user, true));

        if (isset($_SESSION['flash_message']) && is_array($_SESSION['flash_message'])) {
            $_SESSION['flash_message'] = $_SESSION['flash_message']['message'] ?? 'Success';
        }
        if (isset($_SESSION['flash_error']) && is_array($_SESSION['flash_error'])) {
            $_SESSION['flash_error'] = $_SESSION['flash_error']['message'] ?? 'Error occurred';
        }

        $user['name'] = strval($user['name']);
        $user['email'] = strval($user['email']);

        $initial = strtoupper(substr($user['name'], 0, 1));

        $stats = $this->orderModel->getOrderStats($_SESSION['user_id']);
        
        $totalOrders = $stats['total_orders'] ?? 0;
        $completedOrders = $stats['completed_orders'] ?? 0;
        $totalSpent = $stats['total_spent'] ?? 0;

        require BASE_PATH . '/src/views/buyer/profile.php';
    }

    public function updateProfile() {
        $name = $_POST['name'] ?? '';
        $address = $_POST['address'] ?? '';

        if (empty($name)) {
            $_SESSION['flash_error'] = "Nama tidak boleh kosong";
            header('Location: /buyer/profile');
            exit;
        }

        try {
            $success = $this->userModel->updateProfile($_SESSION['user_id'], [
                'name' => $name,
                'address' => $address
            ]);

            if ($success) {
                $_SESSION['flash_message'] = "Profil berhasil diperbarui";
            } else {
                $_SESSION['flash_error'] = "Gagal memperbarui profil";
            }
        } catch (\Exception $e) {
            error_log("Profile update error: " . $e->getMessage());
            $_SESSION['flash_error'] = "Terjadi kesalahan saat memperbarui profil";
        }

        header('Location: /buyer/profile');
        exit;
    }

    public function changePassword() {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['flash_error'] = "Semua field password harus diisi";
            header('Location: /buyer/profile');
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['flash_error'] = "Password baru tidak cocok";
            header('Location: /buyer/profile');
            exit;
        }

        try {
            $user = $this->userModel->findById($_SESSION['user_id']);
            
            if (!$user || !password_verify($currentPassword, $user['password'])) {
                $_SESSION['flash_error'] = "Password saat ini tidak valid";
                header('Location: /buyer/profile');
                exit;
            }

            $success = $this->userModel->updatePassword($_SESSION['user_id'], $newPassword);

            if ($success) {
                $_SESSION['flash_message'] = "Password berhasil diperbarui";
            } else {
                $_SESSION['flash_error'] = "Gagal memperbarui password";
            }
        } catch (\Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            $_SESSION['flash_error'] = "Terjadi kesalahan saat mengubah password";
        }

        header('Location: /buyer/profile');
        exit;
    }

    public function topUpBalance() {
        $amount = (int)($_POST['amount'] ?? 0);

        if ($amount <= 0) {
            $_SESSION['flash_error'] = "Jumlah top up harus lebih dari 0";
            header('Location: /buyer/profile');
            exit;
        }

        try {
            $success = $this->userModel->addBalance($_SESSION['user_id'], $amount);

            if ($success) {
                $_SESSION['flash_message'] = "Top up saldo berhasil";
            } else {
                $_SESSION['flash_error'] = "Gagal melakukan top up";
            }
        } catch (\Exception $e) {
            error_log("Top up error: " . $e->getMessage());
            $_SESSION['flash_error'] = "Terjadi kesalahan saat top up";
        }

        header('Location: /buyer/profile');
        exit;
    }

 
    public function apiTopUp() {
        header('Content-Type: application/json');
        
        $input = json_decode(file_get_contents('php://input'), true);
        $amount = (int)($input['amount'] ?? 0);

        if ($amount <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Jumlah top up harus lebih dari 0'
            ]);
            exit;
        }

        if ($amount < 10000) {
            echo json_encode([
                'success' => false,
                'message' => 'Minimum top up adalah Rp 10.000'
            ]);
            exit;
        }

        try {
            $success = $this->userModel->addBalance($_SESSION['user_id'], $amount);

            if ($success) {
              
                $user = $this->userModel->findById($_SESSION['user_id']);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Top up berhasil',
                    'new_balance' => $user['balance']
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal melakukan top up'
                ]);
            }
        } catch (\Exception $e) {
            error_log("Top up error: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan saat top up'
            ]);
        }
        exit;
    }

    public function decreaseBalance($amount) {
        if ($amount <= 0) {
            return false;
        }

        try {
            // Get current user balance
            $user = $this->userModel->findById($_SESSION['user_id']);
            
            if (!$user) {
                return false;
            }

            if ($user['balance'] < $amount) {
                $_SESSION['flash_error'] = "Saldo tidak mencukupi";
                return false;
            }
            $success = $this->userModel->decreaseBalance($_SESSION['user_id'], $amount);

            return $success;
        } catch (\Exception $e) {
            error_log("Decrease balance error: " . $e->getMessage());
            return false;
        }
    }

    public function showBalance() {
     
        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!$user) {
            $_SESSION['flash_error'] = "User tidak ditemukan";
            header('Location: /');
            exit;
        }

        $refundBalance = $this->orderModel->getRefundBalance($_SESSION['user_id']);
        
        $earningBalance = 0;

        $transactions = [];  

        require BASE_PATH . '/src/views/buyer/balance.php';
    }
}