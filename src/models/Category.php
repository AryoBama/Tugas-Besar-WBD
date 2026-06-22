<?php

namespace App\Models;

use PDO;
use Exception;
class Category
{
    private $db;

    private $table = 'categories';
    private $joinTableCategory = 'category_items';

    /**
     * @param PDO $db Objek koneksi database
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * @return array Daftar semua kategori.
     * @throws Exception Jika query gagal.
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM " . $this->table;
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param int $itemId ID item untuk mendapatkan kategorinya.
     * @return array Daftar kategori yang terkait dengan item.
     * @throws Exception Jika query gagal.
     */
    public function findById(int $itemId): array
    {
        try {
            // FIXED: Gunakan c.category_id, bukan c.id
            $sql = "SELECT 
                        c.category_id,
                        c.name
                        
                    FROM " . $this->table . " c
                    WHERE c.category_id = :category_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':category_id', $itemId , PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        } catch (Exception $e) {
            error_log("Error in Category::findById: " . $e->getMessage());
            throw $e;
        }
    }
}

