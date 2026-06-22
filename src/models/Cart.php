<?php

namespace App\Models;

use PDO;
use Exception;
class Cart {

    private $db;
    private $table = 'cart_items';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getByBuyer(int $buyerId): array
    {
        try
        {
            $sql = "SELECT 
                        c.cart_item_id,
                        c.buyer_id,
                        c.product_id,
                        c.quantity,
                        c.created_at,
                        c.updated_at,
                        
                        p.product_name,
                        p.description,
                        p.price,
                        p.stock,
                        p.main_image_path,
                        p.store_id,
                        s.store_name,
                        s.store_logo_path,
                        (c.quantity * p.price) as subtotal,
                        CASE 
                            WHEN p.stock = 0 THEN true 
                            ELSE false 
                        END as out_of_stock,
                        CASE 
                            WHEN c.quantity > p.stock THEN true 
                            ELSE false 
                        END as quantity_exceeds_stock
                    FROM {$this->table} c
                    INNER JOIN products p ON c.product_id = p.product_id
                    INNER JOIN stores s ON p.store_id = s.store_id
                    WHERE 
                        c.buyer_id = :buyer_id
                        AND p.deleted_at IS NULL
                    ORDER BY c.created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
            $stmt->execute();

            $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Convert boolean strings to actual booleans
            foreach ($cartItems as &$item) {
                $item['out_of_stock'] = (bool)$item['out_of_stock'];
                $item['quantity_exceeds_stock'] = (bool)$item['quantity_exceeds_stock'];
                $item['subtotal'] = (float)$item['subtotal'];
            }

            return $cartItems;
        }
        catch (Exception $e)
        {
            // Handle exception
            error_log("Error in Cart::getByBuyer: " . $e->getMessage());
            throw new Exception("Gagal mengambil data cart: " . $e->getMessage());
        
        }
    }
    public function add(int $buyerId, int $productId, int $quantity = 1): bool
    {
        try
        {
            if ($quantity < 1) {
                throw new Exception("Quantity minimal 1");
            }
            // Check if product exists and available
            $productSql = "SELECT product_id, stock FROM products 
                        WHERE product_id = :product_id AND deleted_at IS NULL";
            $productStmt = $this->db->prepare($productSql);
            $productStmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
            $productStmt->execute();
            $product = $productStmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                throw new Exception("Produk tidak ditemukan");
            }
            if ($product['stock'] < $quantity) {
                throw new Exception("Stok produk tidak mencukupi");
            }

            // Cek apakah item sudah ada di cart
            $checkSql = "SELECT cart_item_id, quantity FROM {$this->table} 
                        WHERE buyer_id = :buyer_id 
                        AND product_id = :product_id";
            
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
            $checkStmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
            $checkStmt->execute();
            $existingItem = $checkStmt->fetch(PDO::FETCH_ASSOC);


            if ($existingItem) {
                // Item sudah ada, update quantity
                $newQuantity = $existingItem['quantity'] + $quantity;
                
                // Check stock availability
                if ($newQuantity > $product['stock']) {
                    throw new Exception("Quantity melebihi stok yang tersedia (stok: {$product['stock']})");
                }

                $updateSql = "UPDATE {$this->table} 
                            SET quantity = :quantity, 
                                updated_at = CURRENT_TIMESTAMP 
                            WHERE cart_item_id = :cart_item_id";
                
                $updateStmt = $this->db->prepare($updateSql);
                $updateStmt->bindParam(':quantity', $newQuantity, PDO::PARAM_INT);
                $updateStmt->bindParam(':cart_item_id', $existingItem['cart_item_id'], PDO::PARAM_INT);
                
                return $updateStmt->execute();
            } else {
                // Jika belum ada, insert item baru
                if ($quantity > $product['stock']) {
                    throw new Exception("Quantity melebihi stok yang tersedia (stok: {$product['stock']})");
                }

                $insertSql = "INSERT INTO {$this->table} 
                            (buyer_id, product_id, quantity, created_at, updated_at) 
                            VALUES (:buyer_id, :product_id, :quantity, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)";
                
                $insertStmt = $this->db->prepare($insertSql);
                $insertStmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
                $insertStmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
                $insertStmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
                
                return $insertStmt->execute();
            }
        } 
        catch (Exception $e) 
        {
            error_log("Error in Cart::add: " . $e->getMessage());
            throw new Exception("Gagal menambahkan item ke cart: " . $e->getMessage());
        }
    }
        
    public function update (int $cartId, int $buyerId, int $quantity): bool
    {
        try
        {
            if ($quantity < 1) {
                throw new Exception("Quantity minimal 1");
            }

            // Cek apakah cart item ada
            $checkSql = "SELECT c.cart_item_id, c.buyer_id, c.product_id, p.stock 
                        FROM {$this->table} c
                        INNER JOIN products p ON c.product_id = p.product_id
                        WHERE c.cart_item_id = :cart_item_id 
                        AND p.deleted_at IS NULL";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->bindParam(':cart_item_id', $cartId, PDO::PARAM_INT);
            $checkStmt->execute();
            $cartItem = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if (!$cartItem) {
                throw new Exception("Item di cart tidak ditemukan");
            }

            if ($cartItem['buyer_id'] != $buyerId) {
                throw new Exception("Anda tidak memiliki akses ke item ini");
            }

            // Cek stok produk
            if ($quantity > $cartItem['stock']) {
                throw new Exception("Quantity melebihi stok yang tersedia (stok: {$cartItem['stock']})");
            }

            // Update quantity
            $updateSql = "UPDATE {$this->table} 
                        SET quantity = :quantity, 
                            updated_at = CURRENT_TIMESTAMP 
                        WHERE cart_item_id = :cart_item_id";
            
            $updateStmt = $this->db->prepare($updateSql);
            $updateStmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $updateStmt->bindParam(':cart_item_id', $cartId, PDO::PARAM_INT);
            
            return $updateStmt->execute();
        }
        catch (Exception $e)
        {
            error_log("Error in Cart::update: " . $e->getMessage());
            throw new Exception("Gagal memperbarui item di cart: " . $e->getMessage());
        }
    }

    public function delete (int $cartId, int $buyerId): bool
    {
        try
        {
            $checkSql = "SELECT buyer_id FROM {$this->table} WHERE cart_item_id = :cart_item_id";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->bindParam(':cart_item_id', $cartId, PDO::PARAM_INT);
            $checkStmt->execute();
            $cartItem = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if (!$cartItem) {
                throw new Exception("Item di cart tidak ditemukan");
            }

            if ((int)$cartItem['buyer_id'] !== $buyerId) {
                throw new Exception("Anda tidak memiliki akses ke item ini");
            }

            $deleteSql = "DELETE FROM {$this->table} WHERE cart_item_id = :cart_item_id";
            $deleteStmt = $this->db->prepare($deleteSql);
            $deleteStmt->bindParam(':cart_item_id', $cartId, PDO::PARAM_INT);
            return $deleteStmt->execute();

        }
        catch (Exception $e)
        {
            error_log("Error in Cart::delete: " . $e->getMessage());
            throw new Exception("Gagal menghapus item dari cart: " . $e->getMessage());
        }
    }

    public function groupByStore(int $buyerId): array
    {
        try 
        {
            $cartItems = $this->getByBuyer(buyerId: $buyerId);

            if(empty($cartItems)) {
                return [];
            }

            $groupedCart = [];

            foreach ($cartItems as $item) {
                $storeId = $item['store_id'];
                if (!isset($groupedCart[$storeId])) {
                    $groupedCart[$storeId] = [
                        'store_info' => [
                                'store_id' => $item['store_id'],
                                'store_name' => $item['store_name'],
                                'store_logo_path' => $item['store_logo_path']
                            ],
                        'items' => [],
                        'total' => 0,
                        'total_items' => 0,
                        'has_out_of_stock' => false,
                        'has_quantity_exceeds_stock' => false,
                    ];
                }
                $groupedCart[$storeId]['items'][] = $item;
                $groupedCart[$storeId]['total'] += $item['subtotal'];
                $groupedCart[$storeId]['total_items'] += $item['quantity'];

                if ($item['out_of_stock']) {
                    $groupedCart[$storeId]['has_out_of_stock'] = true;
                }
                if ($item['quantity_exceeds_stock']) {
                    $groupedCart[$storeId]['has_quantity_exceeds_stock'] = true;
                }
            }

            return $groupedCart;
        }
        catch (Exception $e)
        {
            error_log("Error in Cart::groupByStore: " . $e->getMessage());
            throw new Exception("Gagal mengelompokkan cart berdasarkan toko: " . $e->getMessage());
        }
    }

    public function clearByBuyer (int $buyerId): bool
    {
        try
        {
            $clearSql = "DELETE FROM {$this->table} WHERE buyer_id = :buyer_id";
            
            $clearStmt = $this->db->prepare($clearSql);
            $clearStmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
            
            return $clearStmt->execute();
        }
        catch (Exception $e)
        {
            error_log("Error in Cart::clearByBuyer: " . $e->getMessage());
            throw new Exception("Gagal mengosongkan cart: " . $e->getMessage());
        }
    }
    public function getItemCount(int $buyerId): int
    {
        try {
            $sql = "SELECT COUNT(*) as total 
                   FROM {$this->table} 
                   WHERE buyer_id = :buyer_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("Error in Cart::getItemCount: " . $e->getMessage());
            return 0;
        }
    }

    public function getTotalValue(int $buyerId): float
    {
        try {
            $sql = "SELECT SUM(c.quantity * p.price) as total
                   FROM {$this->table} c
                   INNER JOIN products p ON c.product_id = p.product_id
                   WHERE c.buyer_id = :buyer_id
                   AND p.deleted_at IS NULL";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':buyer_id', $buyerId, PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (float)($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("Error in Cart::getTotalValue: " . $e->getMessage());
            return 0;
        }
    }
    public function findById(int $cartId): ?array
    {
        try {
            $sql = "SELECT 
                        c.cart_item_id,
                        c.buyer_id,
                        c.product_id,
                        c.quantity,
                        c.created_at,
                        c.updated_at,
                        p.product_name,
                        p.price,
                        p.stock,
                        (c.quantity * p.price) as subtotal
                    FROM {$this->table} c
                    INNER JOIN products p ON c.product_id = p.product_id
                    WHERE 
                        c.cart_item_id = :cart_item_id
                        AND p.deleted_at IS NULL";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':cart_item_id', $cartId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $result['subtotal'] = (float)$result['subtotal'];
            }

            return $result ?: null;
        } catch (Exception $e) {
            error_log("Error in Cart::findById: " . $e->getMessage());
            throw new Exception("Gagal mengambil cart item: " . $e->getMessage());
        }
    }


}