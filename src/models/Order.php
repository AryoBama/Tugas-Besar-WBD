<?php

namespace App\Models;

use PDO;
use Exception;


class Order
{
    private $db;
    private $table = 'orders';
    private $itemsTable = 'order_items';
    private $productsTable = 'products';
    private $storesTable = 'stores';    
    private $usersTable = 'users';   

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function create(array $data, ?PDO $transactionDb = null): int
    {
        $db = $transactionDb ?? $this->db;

        $sql = "INSERT INTO " . $this->table . " (buyer_id, store_id, total_price, shipping_address, status)
                VALUES (:buyer_id, :store_id, :total_price, :shipping_address, 'waiting_approval')";

        $stmt = $db->prepare($sql);
        $stmt->bindParam(':buyer_id', $data['buyer_id'], PDO::PARAM_INT);
        $stmt->bindParam(':store_id', $data['store_id'], PDO::PARAM_INT);
        $stmt->bindParam(':total_price', $data['total_price'], PDO::PARAM_INT);
        $stmt->bindParam(':shipping_address', $data['shipping_address']);
        $stmt->execute();

        return (int)$db->lastInsertId();
    }

    /**
     * @param int $orderId Id dari order
     * @param array $items Array of items, yang berisi 'product_id', 'quantity', 'price_at_order'
     * @param PDO|null $transactionDb Optional koneksi PDO untuk begin transaction
     * @return bool True kalau berhasil
     * @throws Exception kalau gagal throw exception
     */
    public function createOrderItems(int $orderId, array $items, ?PDO $transactionDb = null): bool
    {
        $db = $transactionDb ?? $this->db;

        $sql = "INSERT INTO " . $this->itemsTable . " (order_id, product_id, quantity, price_at_order)
                VALUES (:order_id, :product_id, :quantity, :price_at_order)";
        $stmt = $db->prepare($sql);

        foreach ($items as $item) {
            $stmt->execute([
                ':order_id' => $orderId,
                ':product_id' => $item['product_id'],
                ':quantity' => $item['quantity'],
                ':price_at_order' => $item['price_at_order']
            ]);
        }

        return true;
    }

    /**
     * @param int $buyerId
     * @param string|null $status status filter (opsional)
     * @param int $page halaman saat ini (default 1)
     * @param int $perPage banyak item per page (default 10)
     * @return array ['orders' => [], 'total' => 0]
     */
    public function getByBuyer(int $buyerId, ?string $status = 'all', int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        $params = [':buyer_id' => $buyerId];
        
        $sqlBase = "FROM " . $this->table . " o 
                    JOIN " . $this->storesTable . " s ON o.store_id = s.store_id
                    WHERE o.buyer_id = :buyer_id";
        
        $statusFilter = "";
        if ($status && $status !== 'all' && $status !== 'ongoing') {
             $allowedStatuses = ['waiting_approval', 'approved', 'rejected', 'on_delivery', 'received'];
             if (in_array($status, $allowedStatuses)) {
                 $statusFilter = " AND o.status = :status";
                 $params[':status'] = $status;
             }
        }

        if ($status == 'ongoing') {
            $statusFilter = " AND (o.status = 'waiting_approval' OR o.status = 'approved' OR o.status = 'on_delivery')";
        }
        
        $sqlCount = "SELECT COUNT(*) " . $sqlBase . $statusFilter;
        $stmtCount = $this->db->prepare($sqlCount);
        $stmtCount->execute($params);
        $total = $stmtCount->fetchColumn();

        $sqlOrders = "SELECT o.*, s.store_name " . $sqlBase . $statusFilter . " 
                      ORDER BY o.created_at DESC 
                      LIMIT :limit OFFSET :offset";
        
        $stmtOrders = $this->db->prepare($sqlOrders);
        foreach ($params as $key => &$val) {
             $stmtOrders->bindParam($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmtOrders->bindParam(':limit', $perPage, PDO::PARAM_INT);
        $stmtOrders->bindParam(':offset', $offset, PDO::PARAM_INT);
        
        $stmtOrders->execute();
        $orders = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);

        return ['orders' => $orders, 'total' => (int)$total, 'page' => $page, 'perPage' => $perPage];
    }

    /**
     * @param int $storeId
     * @param string|null $status
     * @param int $page 
     * @param int $perPage
     * @return array ['orders' => [], 'total' => 0]
     */
    public function getBySeller(int $storeId, array $filters = [], int $page = 1, int $perPage = 10): array
    {
         $status = $filters['status'] ?? 'all';
         $search = $filters['search'] ?? null;

         $offset = ($page - 1) * $perPage;
         $params = [':store_id' => $storeId];
         
         $sqlBase = "FROM " . $this->table . " o 
                     JOIN " . $this->usersTable . " u ON o.buyer_id = u.user_id
                     WHERE o.store_id = :store_id";
         
         if ($status && $status !== 'all') {
              $allowedStatuses = ['waiting_approval', 'approved', 'rejected', 'on_delivery', 'received'];
              if (in_array($status, $allowedStatuses)) {
                  $sqlBase .= " AND o.status = :status";
                  $params[':status'] = $status;
              }
         }

         if ($search) {
             $sqlBase .= " AND (u.name ILIKE :search OR CAST(o.order_id AS TEXT) LIKE :search)";
             $params[':search'] = '%' . $search . '%';
         }
         
         $sqlCount = "SELECT COUNT(*) " . $sqlBase;
         $stmtCount = $this->db->prepare($sqlCount);
         $stmtCount->execute($params);
         $total = $stmtCount->fetchColumn();
 
         $sqlOrders = "SELECT o.*, u.name as buyer_name " . $sqlBase . " 
                       ORDER BY o.created_at DESC 
                       LIMIT :limit OFFSET :offset";
         
         $stmtOrders = $this->db->prepare($sqlOrders);
         
         foreach ($params as $key => &$val) {
              $stmtOrders->bindParam($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
         }
         $stmtOrders->bindParam(':limit', $perPage, PDO::PARAM_INT);
         $stmtOrders->bindParam(':offset', $offset, PDO::PARAM_INT);
         
         $stmtOrders->execute();
         $orders = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);
         return [
             'orders' => $orders, 
             'total_count' => (int)$total, 
             'page' => $page, 
             'perPage' => $perPage
         ];
    }

    /**
     * @param int $orderId
     * @param string $newStatus The new status value
     * @param PDO|null
     * @return bool
     */
    public function updateStatus(int $orderId, string $newStatus, ?PDO $transactionDb = null): bool
    {
        $db = $transactionDb ?? $this->db;
        $sql = "UPDATE " . $this->table . " SET status = :status WHERE order_id = :order_id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':status', $newStatus);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    /**
     * @param int $orderId
     * @return array|false
     */
    public function findByIdWithItems(int $orderId): array|false
    {
        $sqlOrder = "SELECT o.*, s.store_name, u.name as buyer_name 
                     FROM orders o
                     JOIN stores s ON o.store_id = s.store_id
                     JOIN users u ON o.buyer_id = u.user_id
                     WHERE o.order_id = :order_id";
        $stmtOrder = $this->db->prepare($sqlOrder);
        $stmtOrder->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmtOrder->execute();
        $order = $stmtOrder->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return false;
        }

        // Fetch order items
        $sqlItems = "SELECT oi.*, p.product_name, p.main_image_path 
                     FROM order_items oi
                     JOIN " . $this->productsTable . " p ON oi.product_id = p.product_id 
                     WHERE oi.order_id = :order_id";
        $stmtItems = $this->db->prepare($sqlItems);
        $stmtItems->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmtItems->execute();
        $order['items'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        return $order;
    }

    public function findItemsForOrderList(array $orderIds): array
    {

        if (empty($orderIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($orderIds), '?'));

        $sql = "SELECT 
                    oi.*, 
                    p.product_name, 
                    p.main_image_path 
                FROM 
                    " . $this->itemsTable . " oi
                LEFT JOIN 
                    " . $this->productsTable . " p ON oi.product_id = p.product_id
                WHERE 
                    oi.order_id IN ($placeholders)";
        
        try {
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute($orderIds);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            throw new Exception("Gagal mengambil item pesanan: ". $e->getMessage());
        }
    }

    public function findItemsByOrderId(int $orderId): array|false {

        $items = [];
        $sqlItems = "SELECT oi.*, p.product_name, p.main_image_path 
                FROM order_items oi
                JOIN " . $this->productsTable . " p ON oi.product_id = p.product_id 
                WHERE oi.order_id = :order_id";
        $stmtItems = $this->db->prepare($sqlItems);
        $stmtItems->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmtItems->execute();
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        return $items;
    }


    /**
     * @param int $orderId
     * @param PDO|null
     * @return bool
     */
    public function approve(int $orderId, ?PDO $transactionDb = null): bool
    {
        $db = $transactionDb ?? $this->db;
        $sql = "UPDATE " . $this->table . " 
                SET status = 'approved', confirmed_at = NOW() 
                WHERE order_id = :order_id AND status = 'waiting_approval'";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * @param int $orderId
     * @param string $reason
     * @param PDO|null
     * @return bool True on success
     */
    public function reject(int $orderId, string $reason, ?PDO $transactionDb = null): bool
    {
        $db = $transactionDb ?? $this->db;
        $sql = "UPDATE " . $this->table . " 
                SET status = 'rejected', confirmed_at = NOW(), reject_reason = :reason 
                WHERE order_id = :order_id AND status = 'waiting_approval'";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->bindParam(':reason', $reason);
        $stmt->execute();
        
        return $stmt->rowCount() > 0; 
    }

    /**
     * @param int $orderId
     * @param string $deliveryTimestamp
     * @param PDO|null $transactionDb
     * @return bool 
     */
    public function setDeliveryTime(int $orderId, string $deliveryTimestamp, ?PDO $transactionDb = null): bool
    {
        $db = $transactionDb ?? $this->db;
        $sql = "UPDATE " . $this->table . " 
                SET status = 'on_delivery', delivery_time = :delivery_time 
                WHERE order_id = :order_id AND status = 'approved'"; 
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->bindParam(':delivery_time', $deliveryTimestamp);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * @param int $orderId
     * @param int $buyerId
     * @param PDO|null
     * @return bool
     */
    public function confirmReceived(int $orderId, int $buyerId, ?PDO $transactionDb = null): bool
    {
        $db = $transactionDb ?? $this->db;
        $sql = "UPDATE " . $this->table . " 
                SET status = 'received', received_at = NOW() 
                WHERE order_id = :order_id 
                  AND buyer_id = :buyer_id 
                  AND status = 'on_delivery'
                  AND NOW() >= delivery_time";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':order_id', $orderId, PDO::PARAM_INT);
        $stmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function getOrderStats(int $buyerId): array
    {
        $sql = "SELECT 
                COUNT(*) as total_orders,
                COUNT(CASE WHEN status = 'received' THEN 1 END) as completed_orders,
                COALESCE(SUM(CASE WHEN status = 'received' THEN total_price END), 0) as total_spent
                FROM " . $this->table . "
                WHERE buyer_id = :buyer_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getRefundBalance(int $buyerId): int
    {
        $sql = "SELECT COALESCE(SUM(total_price), 0) as refund_balance 
                FROM " . $this->table . "
                WHERE buyer_id = :buyer_id 
                AND status = 'rejected'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
        $stmt->execute();
        
        return (int)$stmt->fetchColumn();
    }
    
    public function getCountByStore(int $storeId, string $status): int
    {
        $sql = "SELECT COUNT(*) FROM " . $this->table . " 
                WHERE store_id = :store_id 
                AND status = :status";
        
        $params = [
            ':store_id' => $storeId,
            ':status' => $status
        ];

        try {
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':store_id', $params[':store_id'], PDO::PARAM_INT);
            $stmt->bindParam(':status', $params[':status'], PDO::PARAM_STR);
            
            $stmt->execute();
            
            return (int)$stmt->fetchColumn(); 

        } catch (Exception $e) {
            throw new Exception("Gagal menghitung pesanan: " . $e->getMessage());
        }
    }
}
