<?php

namespace App\Models;

use PDO;
use Exception;

class Product
{

    private $db;

    private $table = 'products';

    private $joinTableCategory = 'category_items';
    
    private $categoryTable = 'categories';

    private $orderItemsTable = 'order_items';

    private $ordersTable = 'orders';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(array $data): int
    {

        try {
            $sql = "INSERT INTO " . $this->table . " (store_id, product_name, description, price, stock, main_image_path)
                    VALUES (:store_id, :product_name, :description, :price, :stock, :main_image_path)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':store_id', $data['store_id'], PDO::PARAM_INT);
            $stmt->bindParam(':product_name', $data['product_name']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':price', $data['price'], PDO::PARAM_INT);
            $stmt->bindParam(':stock', $data['stock'], PDO::PARAM_INT);
            $stmt->bindParam(':main_image_path', $data['main_image_path']);
            
            $stmt->execute();
            
            $productId = $this->db->lastInsertId();

            $sqlCategory = "INSERT INTO " . $this->joinTableCategory . " (product_id, category_id)
                            VALUES (:product_id, :category_id)";
            
            $stmtCategory = $this->db->prepare($sqlCategory);
            $stmtCategory->bindParam(':product_id', $productId, PDO::PARAM_INT);
            $stmtCategory->bindParam(':category_id', $data['category_id'], PDO::PARAM_INT);
            $stmtCategory->execute();

            
            return (int)$productId;

        } catch (Exception $e) {
            throw new Exception("Gagal membuat produk: " . $e->getMessage());
        }
    }

    public function update(int $productId, array $data): bool
    {

        try {
            $fields = [];
            $params = [':product_id' => $productId];

            if (isset($data['product_name'])) {
                $fields[] = "product_name = :product_name";
                $params[':product_name'] = $data['product_name'];
            }
            if (isset($data['description'])) {
                $fields[] = "description = :description";
                $params[':description'] = $data['description'];
            }
            if (isset($data['price'])) {
                $fields[] = "price = :price";
                $params[':price'] = $data['price'];
            }
            if (isset($data['stock'])) {
                $fields[] = "stock = :stock";
                $params[':stock'] = $data['stock'];
            }
            if (isset($data['main_image_path'])) {
                $fields[] = "main_image_path = :main_image_path";
                $params[':main_image_path'] = $data['main_image_path'];
            }
            
            if (!empty($fields)) {
                $fields[] = "updated_at = NOW()";
                $sql = "UPDATE " . $this->table . " SET " . implode(", ", $fields) . " WHERE product_id = :product_id";
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);
            }

            if (isset($data['category_id'])) {
                $sqlCategory = "UPDATE " . $this->joinTableCategory . " 
                                SET category_id = :category_id 
                                WHERE product_id = :product_id";
                
                $stmtCategory = $this->db->prepare($sqlCategory);
                $stmtCategory->bindParam(':category_id', $data['category_id'], PDO::PARAM_INT);
                $stmtCategory->bindParam(':product_id', $productId, PDO::PARAM_INT);
                $stmtCategory->execute();
            }

            return true;

        } catch (Exception $e) {
            throw new Exception("Gagal mengupdate produk: " . $e->getMessage());
        }
    }

   
    public function softDelete(int $productId, int $storeId): bool
    {
        $db = $transactionDb ?? $this->db;

        $checkSql = "SELECT COUNT(*)
                     FROM " . $this->orderItemsTable . " oi
                     JOIN " . $this->ordersTable . " o ON oi.order_id = o.order_id
                     WHERE oi.product_id = :product_id
                     AND o.status IN ('waiting_approval', 'approved', 'on_delivery')";
        
        try {
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
            $checkStmt->execute();
            
            $activeOrderCount = (int)$checkStmt->fetchColumn();

            if ($activeOrderCount > 0) {
                throw new Exception("Produk tidak dapat dihapus karena sedang dalam proses pesanan aktif.");
            }

            $sql = "UPDATE " . $this->table . " 
                    SET deleted_at = NOW() 
                    WHERE product_id = :product_id AND store_id = :store_id";
            
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
            $stmt->bindParam(':store_id', $storeId, PDO::PARAM_INT);
            
            return $stmt->execute();

        } catch (Exception $e) {

            throw $e;
        }
    }

    /**
     * @param int $storeId ID toko.
     * @return array Daftar produk.
     */
    public function getByStore(int $storeId): array
    {
        $sql = "SELECT 
                    p.product_id, 
                    p.product_name, 
                    p.price, 
                    p.stock, 
                    p.main_image_path,
                    c.name as category_name
                FROM 
                    " . $this->table . " p
                JOIN 
                    " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                JOIN
                    " . $this->categoryTable . " c ON ci.category_id = c.category_id
                WHERE 
                    p.store_id = :store_id 
                    AND p.deleted_at IS NULL
                ORDER BY 
                    p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':store_id', $storeId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $productId)
    {
        $sql = "SELECT 
                    p.*, 
                    ci.category_id
                FROM 
                    " . $this->table . " p
                JOIN 
                    " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                WHERE 
                    p.product_id = :product_id 
                    AND p.deleted_at IS NULL";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function decreaseStock(int $productId, int $quantity): bool
    {
        $db = $this->db;

        $sql = "UPDATE " . $this->table . " 
                SET stock = stock - :quantity 
                WHERE product_id = :product_id AND stock >= :quantity";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    public function search(string $keyword): array
    {
        $likeKeyword = '%' . $keyword . '%';
        
        $sql = "SELECT 
                    p.product_id, 
                    p.product_name, 
                    p.price, 
                    p.stock, 
                    p.main_image_path,
                    c.name as category_name
                FROM 
                    " . $this->table . " p
                JOIN 
                    " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                JOIN
                    " . $this->categoryTable . " c ON ci.category_id = c.category_id
                WHERE 
                    LOWER(p.product_name) LIKE LOWER(:keyword) 
                    AND p.deleted_at IS NULL
                    
                ORDER BY 
                    p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':keyword', $likeKeyword,PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll(): array
    {
        $sql = "SELECT 
                    p.product_id, 
                    p.product_name, 
                    p.price, 
                    p.stock, 
                    p.main_image_path,
                    c.name as category_name
                FROM 
                    " . $this->table . " p
                JOIN 
                    " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                JOIN
                    " . $this->categoryTable . " c ON ci.category_id = c.category_id
                WHERE 
                    p.deleted_at IS NULL
                ORDER BY 
                    p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filter(array $filters = []): array
    {
        $sql = "SELECT 
                    p.product_id, 
                    p.product_name, 
                    p.description,
                    p.price, 
                    p.stock, 
                    p.main_image_path,
                    p.created_at,
                    p.updated_at,
                    c.name as category_name,
                    c.category_id,
                    s.store_name,
                    s.store_id
                FROM 
                    " . $this->table . " p
                LEFT JOIN 
                    " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                LEFT JOIN
                    " . $this->categoryTable . " c ON ci.category_id = c.category_id
                LEFT JOIN
                    stores s ON p.store_id = s.store_id
                WHERE 
                    p.deleted_at IS NULL";
        
        $params = [];

        // Filter by category
        if (!empty($filters['category_id'])) {
            $sql .= " AND ci.category_id = :category_id";
            $params[':category_id'] = (int)$filters['category_id'];
        }

        // Filter by price range
        if (isset($filters['min_price']) && $filters['min_price'] !== null && $filters['min_price'] !== '') {
            $sql .= " AND p.price >= :min_price";
            $params[':min_price'] = (int)$filters['min_price'];
        }
        
        if (isset($filters['max_price']) && $filters['max_price'] !== null && $filters['max_price'] !== '') {
            $sql .= " AND p.price <= :max_price";
            $params[':max_price'] = (int)$filters['max_price'];
        }

        // Filter by store
        if (!empty($filters['store_id'])) {
            $sql .= " AND p.store_id = :store_id";
            $params[':store_id'] = (int)$filters['store_id'];
        }

        // Filter by stock availability
        if (isset($filters['in_stock']) && $filters['in_stock'] === true) {
            $sql .= " AND p.stock > 0";
        }

        // Sorting
        $allowedSortColumns = ['created_at', 'updated_at', 'price', 'product_name', 'stock'];
        $sortBy = in_array($filters['sort_by'] ?? '', $allowedSortColumns) 
            ? $filters['sort_by'] 
            : 'created_at';
        $sortOrder = strtoupper($filters['sort_order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
        
        $sql .= " ORDER BY p." . $sortBy . " " . $sortOrder;

        // Execute query
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   public function paginate(int $page = 1, int $perPage = 12, array $filters = []): array
    {
        $allowedPerPage = [4,8,12,20];
        if(!in_array($perPage, $allowedPerPage)){
            $perPage = 12;
        }
        $page = max(1, $page);
        $perPage = max(1, $perPage);

        
        $countSql = "SELECT COUNT(DISTINCT p.product_id) as total
                    FROM " . $this->table . " p
                    LEFT JOIN " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                    LEFT JOIN " . $this->categoryTable . " c ON ci.category_id = c.category_id
                    LEFT JOIN stores s ON p.store_id = s.store_id
                    WHERE p.deleted_at IS NULL";

        $sql = "SELECT 
                    p.product_id, 
                    p.product_name, 
                    p.description,
                    p.price, 
                    p.stock, 
                    p.main_image_path,
                    p.created_at,
                    p.updated_at,
                    c.name as category_name,
                    c.category_id,
                    s.store_name,
                    s.store_id
                FROM 
                    " . $this->table . " p
                LEFT JOIN 
                    " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                LEFT JOIN
                    " . $this->categoryTable . " c ON ci.category_id = c.category_id
                LEFT JOIN
                    stores s ON p.store_id = s.store_id
                WHERE 
                    p.deleted_at IS NULL";
        
        $params = [];

        if (!empty($filters['category_ids']) && is_array($filters['category_ids'])) {
            $placeholders = [];
            foreach ($filters['category_ids'] as $index => $categoryId) {
                $key = ':category_' . $index;
                $placeholders[] = $key;
                $params[$key] = (int)$categoryId;
            }
            $filterCondition = " AND ci.category_id IN (" . implode(',', $placeholders) . ")";
            $sql .= $filterCondition;
            $countSql .= $filterCondition;
        }
        elseif (!empty($filters['category_id'])) {
            $filterCondition = " AND ci.category_id = :category_id";
            $sql .= $filterCondition;
            $countSql .= $filterCondition;
            $params[':category_id'] = (int)$filters['category_id'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== null && $filters['min_price'] !== '') {
            $filterCondition = " AND p.price >= :min_price";
            $sql .= $filterCondition;
            $countSql .= $filterCondition;
            $params[':min_price'] = (int)$filters['min_price'];
        }
        
        if (isset($filters['max_price']) && $filters['max_price'] !== null && $filters['max_price'] !== '') {
            $filterCondition = " AND p.price <= :max_price";
            $sql .= $filterCondition;
            $countSql .= $filterCondition;
            $params[':max_price'] = (int)$filters['max_price'];
        }

        if (!empty($filters['store_id'])) {
            $filterCondition = " AND p.store_id = :store_id";
            $sql .= $filterCondition;
            $countSql .= $filterCondition;
            $params[':store_id'] = (int)$filters['store_id'];
        }

        if (isset($filters['in_stock']) && $filters['in_stock'] === true) {
            $filterCondition = " AND p.stock > 0";
            $sql .= $filterCondition;
            $countSql .= $filterCondition;
        }

        if (!empty($filters['search'])) {
            $searchKeyword = '%' . $filters['search'] . '%';
            $filterCondition = " AND (LOWER(p.product_name) LIKE LOWER(:search) OR LOWER(p.description) LIKE LOWER(:search))";
            $sql .= $filterCondition;
            $countSql .= $filterCondition;
            $params[':search'] = $searchKeyword;
        }

        // Get total count
        $stmtCount = $this->db->prepare($countSql);
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $total = (int)$stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

        $totalPages = (int)ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;

        // Sorting
        $allowedSortColumns = ['created_at', 'updated_at', 'price', 'product_name', 'stock'];

        $sort = $filters['sort_by'];
        $parts = explode('_', $sort);
        $order = array_pop($parts);
        $field = implode('_', $parts);

        $sortBy = in_array($field ?? '', $allowedSortColumns) 
            ? $field 
            : 'created_at';
        $sortOrder = strtoupper($order ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
        
        $sql .= " ORDER BY p." . $sortBy . " " . $sortOrder;
        $sql .= " LIMIT :limit OFFSET :offset";

        // Execute query
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_prev' => $page > 1,
            'has_next' => $page < $totalPages,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }

    public function getById($id)
    {
        $sql = "
            SELECT 
                p.*,
                s.store_id,
                s.store_name,
                s.store_description,
                u.name as seller_name,
                u.address as seller_address
            FROM products p
            LEFT JOIN stores s ON p.store_id = s.store_id
            LEFT JOIN users u ON s.user_id = u.user_id
            WHERE p.product_id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getCategories($productId)
    {
        $sql = "
            SELECT c.category_id, c.name
            FROM categories c
            INNER JOIN category_items ci ON c.category_id = ci.category_id
            WHERE ci.product_id = :product_id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getImages($productId)
    {

        $product = $this->getById($productId);
        if (!$product) return [];

        return [
            [
                'image_path' => $product['main_image_path'],
                'is_main' => true
            ]
        ];
    }


    public function getRelated($productId, $limit = 8)
    {
        $sql = "
            SELECT DISTINCT
                p.product_id,
                p.product_name,
                p.price,
                p.stock,
                p.main_image_path,
                s.store_name
            FROM products p
            LEFT JOIN stores s ON p.store_id = s.store_id
            INNER JOIN category_items ci ON p.product_id = ci.product_id
            WHERE ci.category_id IN (
                SELECT category_id 
                FROM category_items 
                WHERE product_id = :product_id
            )
            AND p.product_id != :product_id
            AND p.stock > 0
            ORDER BY RANDOM()
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

    public function getWithStore(array $productIds = []): array
    {
        $sql = "SELECT 
                    p.product_id, 
                    p.store_id,
                    p.product_name, 
                    p.description as product_description,
                    p.price, 
                    p.stock, 
                    p.main_image_path,
                    p.created_at as product_created_at,
                    p.updated_at as product_updated_at,
                    c.name as category_name,
                    c.category_id,
                    c.description as category_description,
                    s.store_name,
                    s.description as store_description,
                    s.profile_image_path as store_image,
                    s.created_at as store_created_at
                FROM 
                    " . $this->table . " p
                INNER JOIN
                    stores s ON p.store_id = s.store_id
                LEFT JOIN 
                    " . $this->joinTableCategory . " ci ON p.product_id = ci.product_id
                LEFT JOIN
                    " . $this->categoryTable . " c ON ci.category_id = c.category_id
                WHERE 
                    p.deleted_at IS NULL";
        
        $params = [];

        // Filter by specific product IDs jika ada
        if (!empty($productIds)) {
            $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
            $sql .= " AND p.product_id IN ($placeholders)";
            $params = $productIds;
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        
        if (!empty($params)) {
            $stmt->execute($params);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategory($excludeProductId, $categoryId, $limit = 8)
    {
        try {
            $sql = "
                SELECT DISTINCT
                    p.product_id,
                    p.product_name,
                    p.price,
                    p.stock,
                    p.main_image_path,
                    s.store_name
                FROM products p
                LEFT JOIN stores s ON p.store_id = s.store_id
                WHERE p.category_id = :category_id
                AND p.product_id != :exclude_id
                AND p.deleted_at IS NULL
                AND p.stock > 0
                ORDER BY RANDOM()
                LIMIT :limit
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
            $stmt->bindValue(':exclude_id', $excludeProductId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error in Product::getByCategory: " . $e->getMessage());
            return [];
        }
    }

    public function getCountByStore(int $storeId, ?array $options = null): int
    {
        $sql = "SELECT COUNT(*) FROM " . $this->table . " 
                WHERE store_id = :store_id 
                AND deleted_at IS NULL";
        
        $params = [':store_id' => $storeId];

        if (isset($options['low_stock']) && $options['low_stock'] === true) {
            $sql .= " AND stock < 10"; 
        }
        

        try {
            $stmt = $this->db->prepare($sql);
            
            foreach ($params as $key => &$val) {
                $stmt->bindParam($key, $val, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            
            return (int)$stmt->fetchColumn(); 

        } catch (Exception $e) {
            throw new Exception("Gagal menghitung produk: " . $e->getMessage());
        }
    }

}