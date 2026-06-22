<?php

namespace App\Controllers;

use App\Core\Database;
use App\Models\Store;
use App\Models\Product;
use App\Models\Category;
use App\Utils\Sanitizer;
use Exception;

class StoreController
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function show($params)
    {
        try {
            $storeId = $params['id'] ?? null;
            if (empty($storeId)) {
                error_log("Store not found for ID: $storeId");
                header('Location: /');
                return;
            }
            
            $storeId = Sanitizer::sanitizeInt($storeId);

            if ($storeId <= 0) {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'message' => 'Store ID tidak valid'
                ];
                header('Location: /');
                exit;
            }

            $storeModel = new Store($this->db);
            $store = $storeModel->findById($storeId);

            if (empty($store) || empty($store['store_id'])) {
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'message' => 'Toko tidak ditemukan'
                ];
                header('Location: /');
                exit;
            }
            if (!is_array($store) || empty($store)) {
                error_log("ERROR: Store data kosong atau bukan array");
                header('Location: /');
                exit;
            }

            $store['id'] = $store['store_id'];
            $store['name'] = $store['store_name']; 
            $store['description'] = $store['store_description'] ?? '';
            $store['logo_url'] = !empty($store['store_logo_path']) 
                ? '/uploads/stores/' . $store['store_logo_path'] 
                : null;
            
            if (!isset($store['seller_name'])) {
                $store['seller_name'] = 'Unknown Seller';
            }
           
            $store['created_at'] = $store['created_at'] ?? date('Y-m-d H:i:s');


            // Get store products
            $productModel = new Product($this->db);
            $products = $productModel->getByStore($storeId);


            // Format products
            $products = array_map(function($product) {
                return [
                    'id' => $product['product_id'],
                    'name' => $product['product_name'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image_url' => $product['main_image_path'] 
                        ? '/' . $product['main_image_path'] 
                        : null,
                    'category_name' => $product['category_name'] ?? null,
                    'image' => $product['main_image_path']
                ];
            }, $products);
            
            $categoryModel = new Category($this->db);
            $categories = $categoryModel->getAll();

            // Format categories
            $categories = array_map(function($cat) {
                return [
                    'id' => $cat['category_id'],
                    'name' => $cat['name']
                ];
            }, $categories);

            // Total products
            $totalProducts = count($products);

            $data = [
                'store' => $store,
                'products' => $products,
                'categories' => $categories,
                'totalProducts' => $totalProducts,
                'pageTitle' => $store['name'] . ' - Nimonspedia'
            ];

            extract($data);
            require_once BASE_PATH . '/src/views/buyer/store-detail.php';

        } catch (Exception $e) {
            error_log("Error in StoreController::show: " . $e->getMessage());

            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Gagal memuat toko: ' . $e->getMessage()
            ];
            header('Location: /');
            exit;
        }
    }

        
}