<?php

namespace App\Models;

use PDO;
use Exception;

class Store{

    private $db;

    private $table = 'stores';

    /**
     * @param PDO $db Objek koneksi database
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * @param array $data Data store dari controller, harus berisi:
     * - user_id
     * - store_name
     * - store_description
     * - store_logo_path
     * - balance
     * @return int ID store yang baru dibuat.
     * @throws Exception Jika transaksi gagal.
     */

    public function create(array $data, ?\PDO $transactionDb = null): int
    {
        $db = $transactionDb ?? $this->db;

        $sql = "INSERT INTO " . $this->table . " (user_id, store_name, store_description, store_logo_path, balance)
                VALUES (:user_id, :store_name, :store_description, :store_logo_path, :balance)";
        
        $stmt = $db->prepare($sql);
        
        $stmt->bindParam(':user_id', $data['user_id'], PDO::PARAM_INT);
        $stmt->bindParam(':store_name', $data['store_name']);
        $stmt->bindParam(':store_description', $data['store_description']);
        $stmt->bindParam(':store_logo_path', $data['store_logo_path']);
        $stmt->bindParam(':balance', $data['balance'], PDO::PARAM_INT);
        
        try {
            $stmt->execute();
            $storeId = $db->lastInsertId();
            return (int)$storeId;
        } catch (\PDOException $e) {
            throw new \Exception("Gagal membuat toko: " . $e->getMessage());
        }
    }

    /**
     * @param int $storeId ID store yang akan diupdate.
     * @param array $data Data baru, dapat berisi:
     * - 'store_name'
     * - 'store_description'
     * - 'store_logo_path' (opsional)
     * - 'balance'
     * @return bool True jika berhasil.
     * @throws Exception Jika transaksi gagal.
     */
    public function update(int $storeId, array $data): bool
    {

        $fields = [];
        $params = [':store_id' => $storeId];

        if (isset($data['store_name'])) {
            $fields[] = "store_name = :store_name";
            $params[':store_name'] = $data['store_name'];
        }
        if (isset($data['store_description'])) {
            $fields[] = "store_description = :store_description";
            $params[':store_description'] = $data['store_description'];
        }
        if (isset($data['balance'])) {
            $fields[] = "balance = :balance";
            $params[':balance'] = $data['balance'];
        }
        if (isset($data['store_logo_path'])) {
            $fields[] = "store_logo_path = :store_logo_path";
            $params[':store_logo_path'] = $data['store_logo_path'];
        }
        
        if (!empty($fields)) {
            $fields[] = "updated_at = NOW()";
            $sql = "UPDATE " . $this->table . " SET " . implode(", ", $fields) . " WHERE store_id = :store_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
        }

        return true;
    }

    /**
     * @param userId ambil berdasarkan storeId
     * @return array Mengembalikan semua atribut store dalam bentuk array
     */
    public function getStats($storeId) 
    {
        
        $sql = "SELECT 
            (SELECT COUNT(*) FROM products 
            WHERE store_id = :store_id AND deleted_at IS NULL) AS total_products,
            
            (SELECT COUNT(*) FROM orders 
            WHERE store_id = :store_id AND status = 'waiting_approval') AS pending_orders,
            
            (SELECT COUNT(*) FROM products 
            WHERE store_id = :store_id AND stock < 10 AND deleted_at IS NULL) AS low_stock_products,
            
            (SELECT COALESCE(SUM(total_price), 0) FROM orders 
            WHERE store_id = :store_id AND status = 'received') AS total_revenue,
            
            -- This Month Revenue (Postgres-compatible)
            (SELECT COALESCE(SUM(total_price), 0) FROM orders 
            WHERE store_id = :store_id 
            AND status = 'received' 
            AND received_at >= date_trunc('month', CURRENT_DATE)
            AND received_at < date_trunc('month', CURRENT_DATE) + INTERVAL '1 month'
            ) AS revenue_this_month,
            
            -- Total Orders (all time)
            (SELECT COUNT(*) FROM orders 
            WHERE store_id = :store_id) AS total_orders,
            
            -- This Month Orders (Postgres-compatible)
            (SELECT COUNT(*) FROM orders 
            WHERE store_id = :store_id 
            AND created_at >= date_trunc('month', CURRENT_DATE)
            AND created_at < date_trunc('month', CURRENT_DATE) + INTERVAL '1 month'
            ) AS orders_this_month";
        
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['store_id' => $storeId]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($stats['total_orders'] > 0) {
                $stats['avg_order_value'] = (int)($stats['total_revenue'] / $stats['total_orders']);
            } else {
                $stats['avg_order_value'] = 0;
            }
            
            return $stats;
    }

    /**
     * 
     * @return array Mengembalikan semua baris dalam tabel store
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM " . $this->table;
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param int ambil berdasarkan storeId
     * @return array Mengembalikan store dengan id tertentu
     */
    public function findById(int $storeId): array
    {
        try {
            $sql = "SELECT 
                        s.*,
                        u.name as seller_name,
                        u.email as seller_email
                    FROM " . $this->table . " s
                    LEFT JOIN users u ON s.user_id = u.user_id
                    WHERE s.store_id = :store_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':store_id', $storeId, PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$result) {
                error_log("Store not found in DB for ID: $storeId");
                return [];
            }
            
            error_log("Store found: " . $result['store_name']);
            return $result;
            
        } catch (Exception $e) {
            error_log("Error in Store::findById: " . $e->getMessage());
            return [];
        }
        
    }

    /**
     * @param int ambil berdasarkan userId
     * @return array Mengembalikan store dengan userId tertentu
     */
    public function findByUserId(int $userId): array
    {
        $sql = "SELECT * FROM  " . $this->table . " s WHERE s.user_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @param int store_id ID store
     * @param int balance Jumlah balance yang mau ditambahkan
     * @return bool True kalau berhasil
     */
    public function addBalance(int $store_id, int $balance): bool {

        $db = $this->db;

        $sql = "UPDATE " . $this->table . " SET balance = :balance WHERE store_id = :store_id";

        $stmt = $db->prepare($sql);

        $stmt->bindParam(":balance", $balance, PDO::PARAM_INT);
        $stmt->bindParam(":store_id", $store_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
