<?php
namespace App\Controllers;

use App\Core\Database;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Store;
use App\Utils\Sanitizer;
use Exception;

class CartController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ];
            header('Location: /login');
            exit;
        }

        // Check role - hanya BUYER yang bisa akses cart
        if ($_SESSION['role'] !== 'BUYER') {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Akses ditolak. Hanya buyer yang dapat mengakses keranjang'
            ];
            header('Location: /');
            exit;
        }

        try {
            $buyerId = $_SESSION['user_id'];
            $cartModel = new Cart($this->db);
            
            $groupedCart = $cartModel->groupByStore($buyerId);

            // calc total
            $grandTotal = 0;
            $totalItems = 0;
            $hasProblems = false;

            foreach ($groupedCart as $storeCart) {
                $grandTotal += $storeCart['total'];
                $totalItems += $storeCart['total_items'];
                
                // Check 
                if ($storeCart['has_out_of_stock'] || $storeCart['has_quantity_exceeds_stock']) {
                    $hasProblems = true;
                }
            }

            // Format total
            $grandTotalFormatted = 'Rp ' . number_format($grandTotal, 0, ',', '.');

            // Check if cart is empty
            $isEmpty = empty($groupedCart);

            // Prepare data for view
            $data = [
                'groupedCart' => $groupedCart,
                'grandTotal' => $grandTotal,
                'grandTotalFormatted' => $grandTotalFormatted,
                'totalItems' => $totalItems,
                'hasProblems' => $hasProblems,
                'isEmpty' => $isEmpty,
                'page_title' => 'Keranjang Belanja'
            ];

            extract($data);
            require_once BASE_PATH . '/src/views/buyer/cart.php';

        } catch (Exception $e) {
            error_log("Error in CartController::index: " . $e->getMessage());
            
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Gagal memuat keranjang: ' . $e->getMessage()
            ];
            
            // Load empty cart view
            $data = [
                'groupedCart' => [],
                'grandTotal' => 0,
                'grandTotalFormatted' => 'Rp 0',
                'totalItems' => 0,
                'hasProblems' => false,
                'isEmpty' => true,
                'page_title' => 'Keranjang Belanja'
            ];
            
            extract($data);
            require_once BASE_PATH . '/src/views/buyer/cart.php';
        }
    }

    /**
     * Add product to cart (AJAX)
     */
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']);
            exit;
        }

        header('Content-Type: application/json');

        // Check authentication
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ]);
            exit;
        }

        // Check role
        if ($_SESSION['role'] !== 'BUYER') {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya buyer yang dapat menambahkan ke keranjang'
            ]);
            exit;
        }

        try {
            $buyerId = $_SESSION['user_id'];

            // Get input from POST or JSON
            $input = json_decode(file_get_contents('php://input'), true);
            
            // jika bukan JSON
            if (!$input) {
                $input = $_POST;
            }

            // Validate input
            if (!isset($input['product_id'])) {
                throw new Exception("Product ID tidak boleh kosong", 400);
            }

            $productId = Sanitizer::sanitizeInt($input['product_id']);
            $quantity = isset($input['quantity']) ? Sanitizer::sanitizeInt($input['quantity']) : 1;

            if ($productId <= 0) {
                throw new Exception("Product ID tidak valid", 400);
            }

            if ($quantity < 1) {
                throw new Exception("Quantity minimal 1", 400);
            }

            $productModel = new Product($this->db);
            $product = $productModel->findById($productId);

            if (!$product) {
                throw new Exception("Produk tidak ditemukan", 404);
            }

            if ($product['deleted_at'] !== null) {
                throw new Exception("Produk tidak tersedia", 404);
            }

            if ($product['stock'] < 1) {
                throw new Exception("Produk sedang habis stok", 400);
            }

            if ($quantity > $product['stock']) {
                throw new Exception("Stok tidak mencukupi. Tersedia: {$product['stock']}", 400);
            }

            // Add to cart
            $cartModel = new Cart($this->db);
            $success = $cartModel->add($buyerId, $productId, $quantity);

            if ($success) {
                // Get updated cart count
                $cartCount = $cartModel->getItemCount($buyerId);

                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Produk berhasil ditambahkan ke keranjang',
                    'cart_count' => $cartCount,
                    'product_name' => $product['product_name']
                ]);
            } else {
                throw new Exception("Gagal menambahkan produk ke keranjang");
            }

        } catch (Exception $e) {
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);

            error_log("Error in CartController::add: " . $e->getMessage());

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Update cart item quantity (AJAX)
     * POST /cart/update
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']);
            exit;
        }

        header('Content-Type: application/json');

        // Check authentication
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ]);
            exit;
        }

        // Check role
        if ($_SESSION['role'] !== 'BUYER') {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'Akses ditolak'
            ]);
            exit;
        }

        try {
            $buyerId = $_SESSION['user_id'];

            // Get input from POST or JSON
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $input = $_POST;
            }

            // Validate input
            if (!isset($input['cart_id']) || !isset($input['quantity'])) {
                throw new Exception("Cart ID dan quantity tidak boleh kosong", 400);
            }

            $cartId = Sanitizer::sanitizeInt($input['cart_id']);
            $quantity = Sanitizer::sanitizeInt($input['quantity']);

            // Validate cart ID
            if ($cartId <= 0) {
                throw new Exception("Cart ID tidak valid", 400);
            }

            // Validate quantity
            if ($quantity < 1) {
                throw new Exception("Quantity minimal 1", 400);
            }

            // Update cart
            $cartModel = new Cart($this->db);
            $success = $cartModel->update($cartId, $buyerId, $quantity);

            if ($success) {
                // Get updated cart item untuk calculate subtotal
                $cartItem = $cartModel->findById($cartId);

                if ($cartItem) {
                    $newSubtotal = $cartItem['subtotal'];
                    $newSubtotalFormatted = 'Rp ' . number_format($newSubtotal, 0, ',', '.');

                    // Get updated cart count & total
                    $cartCount = $cartModel->getItemCount($buyerId);
                    $cartTotal = $cartModel->getTotalValue($buyerId);
                    $cartTotalFormatted = 'Rp ' . number_format($cartTotal, 0, ',', '.');

                    http_response_code(200);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Quantity berhasil diupdate',
                        'new_quantity' => $quantity,
                        'new_subtotal' => $newSubtotal,
                        'new_subtotal_formatted' => $newSubtotalFormatted,
                        'cart_count' => $cartCount,
                        'cart_total' => $cartTotal,
                        'cart_total_formatted' => $cartTotalFormatted
                    ]);
                } else {
                    http_response_code(200);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Quantity berhasil diupdate'
                    ]);
                }
            } else {
                throw new Exception("Gagal mengupdate quantity");
            }

        } catch (Exception $e) {
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);

            error_log("Error in CartController::update: " . $e->getMessage());

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Delete cart item (AJAX)
     */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']);
            exit;
        }

        header('Content-Type: application/json');

        // Check authentication
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ]);
            exit;
        }

        // Check role
        if ($_SESSION['role'] !== 'BUYER') {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'Akses ditolak'
            ]);
            exit;
        }

        try {
            $buyerId = $_SESSION['user_id'];

            // Get input from POST or JSON
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $input = $_POST;
            }

            if (!isset($input['cart_id'])) {
                throw new Exception("Cart ID tidak boleh kosong", 400);
            }

            $cartId = Sanitizer::sanitizeInt($input['cart_id']);

            if ($cartId <= 0) {
                throw new Exception("Cart ID tidak valid", 400);
            }

            // Delete cart item
            $cartModel = new Cart($this->db);
            $success = $cartModel->delete($cartId, $buyerId);

            if ($success) {
                // Get updated cart count & total
                $cartCount = $cartModel->getItemCount($buyerId);
                $cartTotal = $cartModel->getTotalValue($buyerId);
                $cartTotalFormatted = 'Rp ' . number_format($cartTotal, 0, ',', '.');

                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Item berhasil dihapus dari keranjang',
                    'cart_count' => $cartCount,
                    'cart_total' => $cartTotal,
                    'cart_total_formatted' => $cartTotalFormatted
                ]);
            } else {
                throw new Exception("Gagal menghapus item dari keranjang");
            }

        } catch (Exception $e) {
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);

            error_log("Error in CartController::delete: " . $e->getMessage());

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    /**
     * Get cart count (AJAX)
     */

    public function getCount()
    {
        header('Content-Type: application/json');

        // Check authentication
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu',
                'count' => 0
            ]);
            exit;
        }

        // Check role
        if ($_SESSION['role'] !== 'BUYER') {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'Akses ditolak',
                'count' => 0
            ]);
            exit;
        }

        try {

            $buyerId = $_SESSION['user_id'];
            $cartModel = new Cart($this->db);

            // Get cart count
            $count = $cartModel->getItemCount($buyerId);

            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'count' => $count
            ]);

        } catch (Exception $e) {
            error_log("Error in CartController::getCount: " . $e->getMessage());

            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage(),
                'count' => 0
            ]);
        }
        exit;
    }
    
}