<?php

namespace App\Controllers;

use App\Core\Database;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;   
use App\Models\Store;     
use App\Models\Cart;                
use App\Models\Category;                
use App\Utils\Sanitizer;
use Exception;
use PDO;

class OrderController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function showCheckout()
    {
        // TODO Endpoint cuma bisa diakses dari cart dengan method post
        // TODO validasi kalau cart kosong redirect ke cart
        // TODO harusnya ini di middleware handlenya
        if (!isset($_SESSION['user_id'])){
            header('Location: /login');
        }
        $buyerId = $_SESSION['user_id'];

        try {
            $cartModel = new Cart($this->db);
            $groupedCart = $cartModel->groupByStore($buyerId);

            if (empty($groupedCart)) {
                $_SESSION['flash_message'] = [
                    "type" => 'success',
                    "message" => 'Cart kosong, silakan belanjag terlebih dahulu'
                ];
                header('Location: /cart');
                exit;
            }

            $userModel = new User($this->db);
            $buyerInfo = $userModel->findById($buyerId);

            $grandTotal = 0;
            $totalItems = 0;


            foreach ($groupedCart as $cart) {
                $grandTotal += $cart['total'];
                $totalItems += $cart['total_items'];
            }

            $_SESSION['checkout_data'] = [
            'items' => $groupedCart,
            'total' => $grandTotal,
            'buyerInfo' => $buyerInfo
            ];

            $data = [
                'groupedCart' => $groupedCart,
                'grandTotal' => $grandTotal,
                'buyerInfo' => $buyerInfo,
                'total_items' => $totalItems
            ];

            extract($data);
            require_once BASE_PATH . '/src/views/buyer/checkout.php';

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }


    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /cart'); exit;
        }

        if (!isset($_SESSION['checkout_data'])) {
            header('Location: /cart'); exit;
        }

        $buyerId = $_SESSION['user_id'];
        $checkoutData = $_SESSION['checkout_data'];
        $cartModel = new Cart($this->db);
        $userModel = new User($this->db);
        $productModel = new Product($this->db);
        $orderModel = new Order($this->db);
        
        try {
            $shippingAddress = Sanitizer::sanitizeString($checkoutData['buyerInfo']['address']);
            $cartItems = $checkoutData['items'];
            if (empty($cartItems)) {
                throw new Exception("Keranjang belanja kosong.");
            }


            $this->db->beginTransaction();
            $grandTotal = $checkoutData['total'] + count($checkoutData['items']) * 15000;
            $buyerInfo = $checkoutData['buyerInfo'];

            // TODO Cek apakah produk udah dihapus atau belum

            if ($grandTotal > $buyerInfo['balance'] ) {
                throw new Exception('Saldo anda tidak cukup');
            }

            // Hold saldo buyer
            $userModel->decreaseBalance($buyerId, $grandTotal);

            foreach ($cartItems as $storeId => $storeData) {
                $totalPrice = 0;
                foreach ($storeData['items'] as $item) {
                    $totalPrice += $item['quantity'] * $item['price'];
                    $productModel->decreaseStock($item['product_id'], $item['quantity'], $this->db);
                }

                $orderData = [
                    'buyer_id' => $buyerId,
                    'store_id' => $storeId,
                    'total_price' => $totalPrice,
                    'shipping_address' => $shippingAddress
                ];

                // Buat orderan
                $orderId = $orderModel->create($orderData, $this->db);

                $orderItemsData = [];
                foreach ($storeData['items'] as $item) {
                    $orderItemsData[] = [
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price_at_order' => $item['price']
                    ];
                }
                $orderModel->createOrderItems($orderId, $orderItemsData, $this->db);
            }

            // Ngurangin dari cart nya
            $cartModel->clearByBuyer($buyerId, $this->db);

            if (isset($_SESSION['checkout_data'])) {unset($_SESSION['checkout_data']);}
            $this->db->commit();

            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Checkout berhasil! Pesanan Anda sedang diproses.'];
            header('Location: /orders');
            exit;

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Checkout gagal: ' . $e->getMessage()];
            header('Location: /checkout');
            exit;
        }
    }

    public function buyerOrders()
    {
        // Cek apakah ini request AJAX
        // TODO pastikan yang bisa akses ini cuma buyyer
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

        try {
            $buyerId = $_SESSION['user_id'];
            
            // 'status' akan datang dari 'data-status' atau 'data-filter' di JS
            $status = Sanitizer::sanitizeString($_GET['status'] ?? 'all');
            $search = Sanitizer::sanitizeString($_GET['search'] ?? null);
            $categoryId = Sanitizer::sanitizeInt($_GET['category_id'] ?? null);
            $date = Sanitizer::sanitizeString($_GET['date'] ?? null); // Format 'YYYY-MM-DD'
            $page = Sanitizer::sanitizeInt($_GET['page'] ?? 1);
            $limit = Sanitizer::sanitizeInt($_GET['limit'] ?? 8);

            $filters = [
                'status' => $status,
                'search' => $search,
                'category_id' => $categoryId,
                'date' => $date
            ];

            $orderModel = new Order($this->db);
            // TODO: Modifikasi OrderModel::getByBuyer agar menerima $filters dan $page/$limit
            $result = $orderModel->getByBuyer($buyerId, $filters['status'], $page, $limit);

        
            foreach ($result['orders'] as $key => $order) {
                if(!isset($order['items'])) {
                    $result['orders'][$key]['items'] = $orderModel->findItemsByOrderId($order['order_id']);
                }
            }

            //--------------------------------------
            $visiblePages = 4;

            $half = floor($visiblePages / 2);

            $totalPages = ceil($result['total'] / $limit);
            $currentPage = $page;
            $start_page = $currentPage - $half;
            $end_page   = $start_page + $visiblePages - 1;

            if ($start_page < 1) {
                $start_page = 1;
                $end_page = $visiblePages;
            }

            if ($end_page > $totalPages) {
                $end_page = $totalPages;
                $start_page = $totalPages - $visiblePages + 1;
                if ($start_page < 1) $start_page = 1;
            }

            //--------------------------------------------
            
            $categoryModel = new Category($this->db);
            $categories = $categoryModel->getAll();

            $paginationData = [
                'currentPage' => $page,
                'perPage' => $limit,
                'total' => $result['total'],
                'totalPages' => $totalPages,
                "has_prev" => $page > 1,
                "has_next" => $page < $totalPages,
                "start_page" => $start_page,
                "end_page" => $end_page
            ];

            if ($isAjax) {

                ob_start();

                $orders = $result['orders'];
                require BASE_PATH . '/src/views/buyer/order_list.php';
                
                $html = ob_get_clean();

                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'success',
                    'html' => $html,
                    'pagination' => $paginationData
                ]);
                exit;
            }
            
            $data = [
                'orders' => $result['orders'],
                'categories' => $categories,
                'initialFilters' => $filters,
                'total' => $result['total'],
                'current_page' => $page,
                'total_pages' => $totalPages,
                "start_page" => $start_page,
                "end_page" => $end_page,
                "has_prev" => $page > 1,
                "has_next" => $page < $totalPages
            ];

            extract($data);
            require_once BASE_PATH . '/src/views/buyer/order-history.php';

        } catch (Exception $e) {
            // Handle error
            if ($isAjax) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            } else {
                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function confirmReceived()
    {
        // TODO: Pastikan hanya BUYER yang bisa akses (RoleMiddleware)
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             http_response_code(405); echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']); exit;
        }

        $buyerId = $_SESSION['user_id'];
        $orderId = Sanitizer::sanitizeInt($_POST['order_id'] ?? null);

        if (!$orderId) {
             http_response_code(400); echo json_encode(['status' => 'error', 'message' => 'Order ID tidak valid.']); exit;
        }


        $orderModel = new Order($this->db);
        $storeModel = new Store($this->db);

        try {
            $this->db->beginTransaction();

            $success = $orderModel->confirmReceived($orderId, $buyerId, $this->db);
            if (!$success) {
                throw new Exception("Gagal mengkonfirmasi pesanan. Pastikan pesanan milik Anda, sedang dikirim, dan sudah melewati waktu pengiriman.", 400);
            }

            $order = $orderModel->findByIdWithItems($orderId);
            if (!$order) throw new Exception("Order tidak ditemukan setelah update status.", 500);

            $storeModel->addBalance($order['store_id'], $order['total_price'], $this->db);

            $this->db->commit();

            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Pesanan berhasil dikonfirmasi.', 'new_status' => 'Received']);
            exit;

        } catch (Exception $e) {
             if ($this->db->inTransaction()) $this->db->rollBack();

            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }


    // --- Metode untuk Seller ---


public function sellerOrders()
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

        try {
            // TODO (Asumsi AuthMiddleware sudah memastikan ini SELLER)
            $userId = $_SESSION['user_id'];
            
            if (!isset($_SESSION['store_id'])) {
                 $storeModel = new \App\Models\Store($this->db);
                 $store = $storeModel->findByUserId($userId);
                 if (!$store) throw new Exception("Toko tidak ditemukan.");
                 $_SESSION['store_id'] = $store['store_id'];
            }
            $storeId = $_SESSION['store_id'];

            // --- 1. Ambil Filter dari URL Query ---
            // (Status default 'waiting_approval' sesuai JS Anda)
            $status = Sanitizer::sanitizeString($_GET['status'] ?? 'waiting_approval');
            $search = Sanitizer::sanitizeString($_GET['search'] ?? null);
            $page = Sanitizer::sanitizeInt($_GET['page'] ?? 1);
            $limit = Sanitizer::sanitizeInt($_GET['limit'] ?? 8);
            $filters = [
                'status' => $status,
                'search' => $search
            ];

            $orderModel = new Order($this->db);
            
            $result = $orderModel->getBySeller($storeId, $filters, $page, $limit);
            $orders = $result['orders'];

            if (!empty($orders)) {
                $orderIds = array_column($orders, 'order_id');
                $allItems = $orderModel->findItemsForOrderList($orderIds);
                $itemsMap = [];
                foreach ($allItems as $item) {
                    $itemsMap[$item['order_id']][] = $item;
                }
                foreach ($orders as $key => $order) {
                    $orders[$key]['items'] = $itemsMap[$order['order_id']] ?? [];
                }
            }

            $counts = [
                'waiting_approval' => $orderModel->getCountByStore($storeId, 'waiting_approval'),
                'approved' => $orderModel->getCountByStore($storeId, 'approved'),
                'on_delivery' => $orderModel->getCountByStore($storeId, 'on_delivery'),
                'received' => $orderModel->getCountByStore($storeId, 'received'),
                'rejected' => $orderModel->getCountByStore($storeId, 'rejected')
            ];

            $visiblePages = 4;

            $half = floor($visiblePages / 2);

            $totalPages = ceil($result['total_count'] / $limit);
            $currentPage = $page;
            $start_page = $currentPage - $half;
            $end_page   = $start_page + $visiblePages - 1;

            if ($start_page < 1) {
                $start_page = 1;
                $end_page = $visiblePages;
            }

            if ($end_page > $totalPages) {
                $end_page = $totalPages;
                $start_page = $totalPages - $visiblePages + 1;
                if ($start_page < 1) $start_page = 1;
            }
            
            $pagination = [
                'currentPage' => $page,
                'perPage' => $limit,
                'total' => $result['total_count'],
                'totalPages' => $totalPages,
                "has_prev" => $page > 1,
                "has_next" => $page < $totalPages,
                "start_page" => $start_page,
                "end_page" => $end_page
            ];

            if ($isAjax) {
                ob_start();
                require BASE_PATH . '/src/views/seller/partials/order_table.php';
                $html = ob_get_clean();

                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'success',
                    'html' => $html,
                    'pagination' => $pagination,
                    'counts' => $counts
                ]);
                exit;
            }

            $data = [
                'orders' => $orders,
                'counts' => $counts,
                'total' => $result['total_count'],
                'current_page' => $page,
                'total_pages' => $totalPages,
                "start_page" => $start_page,
                "end_page" => $end_page,
                "has_prev" => $page > 1,
                "has_next" => $page < $totalPages
            ];
            extract($data);
            require_once BASE_PATH . '/src/views/seller/orders.php';

        } catch (Exception $e) {
        }
    }


    public function approveOrder()
    {
        // TODO: Pastikan hanya SELLER yang bisa akses (RoleMiddleware)
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             http_response_code(405); echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']); exit;
        }

        $storeId = $_SESSION['store_id'];
        $orderId = Sanitizer::sanitizeInt($_POST['order_id'] ?? null);

        if (!$orderId) {
             http_response_code(400); echo json_encode(['status' => 'error', 'message' => 'Order ID tidak valid.']); exit;
        }

        $orderModel = new Order($this->db);

        try {
            $order = $orderModel->findByIdWithItems($orderId);
            if (!$order || $order['store_id'] !== $storeId) {
                throw new Exception("Pesanan tidak ditemukan atau bukan milik toko Anda.", 403);
            }
            if ($order['status'] !== 'waiting_approval') {
                throw new Exception("Pesanan tidak dalam status menunggu persetujuan.", 400);
            }

            $this->db->beginTransaction();
            $success = $orderModel->approve($orderId, $this->db);
             if (!$success) throw new Exception("Gagal menyetujui pesanan.", 500);
            $this->db->commit();

            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Pesanan disetujui.', 'new_status' => 'Approved']);
            exit;

        } catch (Exception $e) {
             if ($this->db->inTransaction()) $this->db->rollBack();
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Menolak pesanan oleh Seller (AJAX).
     */
    public function rejectOrder()
    {
        // TODO: Pastikan hanya SELLER yang bisa akses (RoleMiddleware)
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             http_response_code(405); echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']); exit;
        }

        $storeId = $_SESSION['store_id'];
        $orderId = Sanitizer::sanitizeInt($_POST['order_id'] ?? null);
        $reason = Sanitizer::sanitizeString($_POST['reject_reason'] ?? '');

        if (!$orderId || empty($reason)) {
             http_response_code(400); echo json_encode(['status' => 'error', 'message' => 'Order ID dan alasan penolakan wajib diisi.']); exit;
        }

        // TODO: Inisialisasi model
        $orderModel = new Order($this->db);
        $userModel = new User($this->db);
        $productModel = new Product($this->db);

        try {
            // (KEAMANAN) Verifikasi order milik store ini
            $order = $orderModel->findByIdWithItems($orderId);
            if (!$order || $order['store_id'] !== $storeId) {
                throw new Exception("Pesanan tidak ditemukan atau bukan milik toko Anda.", 403);
            }
             if ($order['status'] !== 'waiting_approval') {
                throw new Exception("Pesanan tidak dalam status menunggu persetujuan.", 400);
            }

            $this->db->beginTransaction();

            // 1. Update status order
            $success = $orderModel->reject($orderId, $reason, $this->db);
            if (!$success) throw new Exception("Gagal menolak pesanan.", 500);


            // TODO implement method addBalance di User
            $userModel->addBalance($order['buyer_id'], $order['total_price']);

            foreach ($order['items'] as $item) {
                $productModel->update($item['product_id'], 
                ["stock" => $item['quantity']], 
                $this->db);
            }

            $this->db->commit();

            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Pesanan ditolak.', 'new_status' => 'Rejected']);
            exit;

        } catch (Exception $e) {
             if ($this->db->inTransaction()) $this->db->rollBack();
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Mengatur waktu pengiriman oleh Seller (AJAX).
     */
    public function setDelivery()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             http_response_code(405); echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']); exit;
        }

        $storeId = $_SESSION['store_id'];
        $orderId = Sanitizer::sanitizeInt($_POST['order_id'] ?? null);
        $deliveryTimeStr = Sanitizer::sanitizeString($_POST['delivery_time'] ?? ''); // Format 'Y-m-d H:i:s'

        // TODO: Validasi format $deliveryTimeStr
        if (!$orderId || empty($deliveryTimeStr)) {
             http_response_code(400); echo json_encode(['status' => 'error', 'message' => 'Order ID dan waktu pengiriman (format Y-m-d H:i:s) wajib diisi.']); exit;
        }

        $orderModel = new Order($this->db);

        try {
            $order = $orderModel->findByIdWithItems($orderId);
            if (!$order || $order['store_id'] !== $storeId) {
                throw new Exception("Pesanan tidak ditemukan atau bukan milik toko Anda.", 403);
            }
             if ($order['status'] !== 'approved') {
                throw new Exception("Pesanan belum disetujui.", 400);
            }
            
            $this->db->beginTransaction();
            $success = $orderModel->setDeliveryTime($orderId, $deliveryTimeStr, $this->db);
             if (!$success) throw new Exception("Gagal mengatur waktu pengiriman.", 500);
            $this->db->commit();

            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Waktu pengiriman diatur.', 'new_status' => 'On Delivery']);
            exit;

        } catch (Exception $e) {
             if ($this->db->inTransaction()) $this->db->rollBack();
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

public function getOrderDetail($params)
    {
        header('Content-Type: application/json');

        try {
            if (!isset($_SESSION['store_id'])) {
                throw new Exception("Sesi toko tidak ditemukan.", 403);
            }
            $storeId = $_SESSION['store_id'];

            $orderModel = new Order($this->db);

            $order = $orderModel->findByIdWithItems($params['orderId']); 

            if (!$order || $order['store_id'] !== $storeId) {
                throw new Exception("Pesanan tidak ditemukan atau Anda tidak memiliki akses.", 404);
            }


            ob_start();

            require BASE_PATH . '/src/views/seller/partials/order_detail_modal.php';
            $html = ob_get_clean();

     
            echo json_encode([
                'status' => 'success',
                'html' => $html
            ]);
            exit;

        } catch (Exception $e) {
            $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            http_response_code($code);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
            exit;
        }
    }
}