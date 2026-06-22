<?php

namespace App\Controllers;

use App\Core\Database;
use App\Models\Store;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Utils\Sanitizer;
use App\Utils\FileUpload;
use App\Utils\Validator;
use App\Utils\Helpers;


use Exception;

class SellerController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
    public function dashboard()
    {

       if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Location: /seller/dashboard');
            exit;
        }

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

        try {
            $userId = $_SESSION["user_id"];
            $userModel = new User($this->db);
            $storeModel = new Store($this->db);
    
            $userInfo = $userModel->findById($userId);
            $currentStore = $storeModel->findByUserId($userId);
            
            if (!$currentStore) {
                throw new Exception("Toko tidak ditemukan.");
            }
            $storeId = $currentStore['store_id'];

            $productModel = new Product($this->db);
            $orderModel = new Order($this->db);

            $totalProducts = $productModel->getCountByStore($storeId);
            $lowStockProducts = $productModel->getCountByStore($storeId,['low_stock' => true]);
            $totalPendingOrders = $orderModel->getCountByStore($storeId, 'waiting_approval');

            $currentStore['created_at'] = Helpers::formatDate($currentStore['created_at']);

            $data = [
                'store' => $currentStore,
                'user' => $userInfo,
                'stats' => [
                    'total_products' => $totalProducts,
                    'pending_orders' => $totalPendingOrders,
                    'low_stock' => $lowStockProducts,
                    'total_revenue' => $currentStore['balance']
                ]
            ];

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode($data);
                exit; 
            } else {
                extract($data);
                require_once BASE_PATH . '/src/views/seller/dashboard.php';
            }

        } catch (Exception $e) {
            // 6. Handle Error untuk kedua jenis request
            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(500); // Kirim status error
                echo json_encode(['error' => $e->getMessage()]);
                exit;
            } else {
                // Tampilkan halaman error atau pesan
                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function updateStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /seller/dashboard');
            exit;
        }

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        
        $userId = $_SESSION['user_id'];
        $store = new Store($this->db);

        try {
            $currentStore = $store->findByUserId($userId);
            if (!$currentStore) {
                throw new \Exception("Toko tidak ditemukan.");
            }
            $storeId = $currentStore['store_id'];
            $oldLogoPath = $currentStore['store_logo_path'];
            
            $dataToUpdate = [];
            $newLogoUploaded = false;
            

            if (isset($_POST['store_name'])) {
                $dataToUpdate['store_name'] = Sanitizer::sanitizeString($_POST['store_name']);
            }else {
                throw new Exception("Nama tidak boleh kosong");
            }

            if (isset($_POST['store_description'])) {
                $dataToUpdate['store_description'] = Sanitizer::sanitizeRichText($_POST['store_description']);
            }else {
                throw new Exception("Deskripsi tidak boleh kosong");
            }

            if (isset($_FILES['store_image']) && $_FILES['store_image']['error'] === UPLOAD_ERR_OK) {
                
                $uploadDir = BASE_PATH . '/public/uploads/products';
                $dbPathDir = 'uploads/products'; 
                
                $uploadOptions = [
                    'allowedExtensions' => ['jpg', 'jpeg', 'png', 'webp'],
                    'maxSize' => 2 * 1024 * 1024,
                    'optimize' => true,
                    'maxWidth' => 800,
                    'maxHeight' => 800,
                    'quality' => 80
                ];

                $uploadResult = FileUpload::handleUpload(
                    $_FILES['store_image'],
                    $uploadDir,
                    $uploadOptions
                );

                if ($uploadResult['status'] === 'error') {
                    throw new \Exception($uploadResult['message']);
                }
                
                $dataToUpdate['store_logo_path'] = $dbPathDir . '/' . $uploadResult['fileName'];
                $newLogoUploaded = true;
            }

            if (empty($dataToUpdate)) {
                $response = ['status' => 'info', 'message' => 'Tidak ada perubahan yang disimpan.'];
                
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode($response);
                    exit;
                } else {
                    $_SESSION['flash_message'] = ['type' => $response['status'], 'message' => $response['message']];
                    header('Location: /seller/dashboard');
                    exit;
                }
            }

            $store->update($storeId, $dataToUpdate);

            if ($newLogoUploaded && !empty($oldLogoPath)) {
                $baseUploadPath = BASE_PATH . '/public/uploads';
                FileUpload::deleteFile($oldLogoPath, $baseUploadPath);
            }

            $response = ['status' => 'success', 'message' => 'Profil toko berhasil diperbarui.', 'store_logo' => (isset($dataToUpdate['store_logo_path']) ? $dataToUpdate['store_logo_path'] : $oldLogoPath)];

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            } else {
                $_SESSION['flash_message'] = ['type' => $response['status'], 'message' => $response['message']];
                header('Location: /seller/dashboard');
                exit;
            }

        } catch (\Exception $e) {
            $response = ['status' => 'error', 'message' => 'Gagal memperbarui toko: ' . $e->getMessage()];

            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode($response);
                exit;
            } else {
                $_SESSION['flash_message'] = ['type' => $response['status'], 'message' => $response['message']];
                header('Location: /seller/dashboard');
                exit;
            }
        }
    }

    public function showProducts(){

        if ($_SERVER['REQUEST_METHOD'] != 'GET') {
            header("Location: /seller/dashboard");
            exit;
        }

        $userId = $_SESSION['user_id'];
        $storeModel = new Store($this->db);
        $productModel = new Product($this->db);
        $categoriesModel = new Category($this->db);
        $page = (int)($_GET['page'] ?? 1);
        $perPage = 5;
        
        
        try {
            // sleep(2);
            $currentStore = $storeModel->findByUserId($userId);
            $filters = [
                "search" => $_GET['search'] ?? '',
                "store_id" => $currentStore['store_id'],
                "category_id" => $_GET['category'] ?? '',
                "sort_by" => $_GET['sort'] ?? ''
            ];
            $data = $productModel->paginate($page, $perPage, $filters );
            $allCategories = $categoriesModel->getAll();
            $allProducts = $data['data'];

            $visiblePages = 4;
            $totalPages = $data['total_pages'];
            $currentPage = $data['current_page'];

            $half = floor($visiblePages / 2);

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

            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

            $total_row = $data['total'];
            $current_page = $data['current_page'];
            $total_pages = $data['total_pages'];
            $has_prev = $data['has_prev'];
            $has_next = $data['has_next'];

            $dataForAjax = [
                "products" => $allProducts,
                "pagination" => [
                    "total" => $total_row,
                    "currentPage" => $current_page,
                    "totalPages" => $total_pages,
                    "start_page" => $start_page,
                    "end_page" => $end_page,
                    "has_prev" => $has_prev,
                    "has_next" => $has_next
                ],
            ];

            $dataForView = [
                "products" => $allProducts,
                "categories" => $allCategories,
                "total_row" => $total_row,
                "start_page" => $start_page,
                "end_page" => $end_page,
                "has_prev" => $has_prev,
                "has_next" => $has_next,
                "current_page" => $current_page
            ];

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode($dataForAjax); // Kirim data AJAX
                exit;
            }

            extract($dataForView);
            require_once BASE_PATH . '/src/views/seller/products.php';
            

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function showAddProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Location: /seller/products');
            exit;
        }

        try {
                        
            $categoryModel = new Category($this->db);
            $categories = $categoryModel->getAll();
            
            $data = [
                'categories' => $categories,
                'product' => null, // 'null' menandakan ini form "Add", bukan "Edit"
                'page_title' => 'Tambah Produk Baru',
                'form_action' => '/seller/products/create' // URL tujuan form POST bisa diubah tergantung implementasi routing
            ];

            extract($data);
            require_once BASE_PATH . '/src/views/seller/product-form.php';

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function storeProduct() 
    {

        if ($_SERVER['REQUEST_METHOD'] != 'POST'){
            header('Location: /seller/products');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $storeModel = new Store($this->db);
        $productModel = new Product($this->db);

        $store = $storeModel->findByUserId($userId);
        $product_name = $_POST['product_name'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        $description = $_POST['description'];
        $category_id = $_POST['category_id'];

        
        try {

            $dataToInsert = [];

            $dataToInsert['store_id'] = $store['store_id'];
            $dataToInsert['product_name'] = Sanitizer::sanitizeString($product_name);
            $dataToInsert['price'] = Sanitizer::sanitizeInt($price);
            $dataToInsert['stock'] = Sanitizer::sanitizeInt($stock);
            $dataToInsert['description'] = Sanitizer::sanitizeRichText($description);
            $dataToInsert['category_id'] = Sanitizer::sanitizeInt($category_id);

            // Validasi nama product
            if (!Validator::validateStringLength($dataToInsert['product_name'],1 , 200)) { 
                throw new Exception("Nama produk tidak boleh kosong atau lebih dari batas");
            }
            
            // Validasi deskripsi
            $plain_text = strip_tags($dataToInsert['description']);
            $length_description = mb_strlen($plain_text, 'UTF-8');
            if ($length_description > 1000) {
                throw new Exception("Deskripsi produk tidak boleh lebih dari 1000 karakter.");
            }

            // Validasi harga
            if ($dataToInsert['price'] < 1000) {
                throw new Exception("Harga produk harus lebih dari 1000 rupiah.");
            }
            
            if ($dataToInsert['stock'] < 0) {
                throw new Exception("Stock produk harus lebih dari 0.");
            }

            if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                
                $uploadDir = BASE_PATH . '/public/uploads/products';
                $dbPathDir = 'uploads/products'; 
                
                $uploadOptions = [
                    'allowedExtensions' => ['jpg', 'jpeg', 'png', 'webp'],
                    'maxSize' => 2 * 1024 * 1024,
                    'optimize' => true,
                    'maxWidth' => 800,
                    'maxHeight' => 800,
                    'quality' => 80
                ];

                $uploadResult = FileUpload::handleUpload(
                    $_FILES['product_image'],
                    $uploadDir,
                    $uploadOptions
                );

                if ($uploadResult['status'] === 'error') {
                    throw new \Exception($uploadResult['message']);
                }
                
                $dataToInsert['main_image_path'] = $dbPathDir . '/' . $uploadResult['fileName'];
            }

            $this->db->beginTransaction();
            $productId = $productModel->create($dataToInsert);
            $this->db->commit();

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'message' => 'Produk berhasil ditambahkan.'
            ];
            header('Location: /seller/products');
            exit;


        } catch (Exception $e){
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Gagal menambahkan produk: ' . $e->getMessage()
            ];
            header('Location: /seller/products/create');
            exit;
        }
    }

    public function showEditProduct($params)
    {
        $productId = $params['productId'];

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Location: /seller/products');
            exit;
        }

        try {
            
            $categoryModel = new Category($this->db);
            $categories = $categoryModel->getAll();
            
            
            $storeModel = new Store($this->db);
            $productModel = new Product($this->db);

            $product = $productModel->findById($productId);

            // validasi apakah id produk tersebut milik seller yang sedang login
            $userId = $_SESSION['user_id'];
            $currentStore = $storeModel->findByUserId($userId);
            
            if (!$product || $product['store_id'] !== $currentStore['store_id']) {
                header("Location: /seller/products");
            }

            
            $data = [
                'categories' => $categories,
                'product' => $product,
                'page_title' => 'Edit Produk ',
                'form_action' => '/seller/products/edit/' . $productId // URL tujuan form POST, bisa diubah tergantung implementasi routing
            ];

            extract($data);
            require_once BASE_PATH . '/src/views/seller/product-form.php';

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function updateProduct($params)
    {
        $productId = $params['productId'];
        if ($_SERVER['REQUEST_METHOD'] != "POST") {
            header('Location: /seller/products');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $storeModel = new Store($this->db);
        $productModel = new Product($this->db);
        
        try {
            $currentStore = $storeModel->findByUserId($userId);

            $storeId = $currentStore['store_id'];

            $product = $productModel->findById($productId);
            if (!$product) {
                throw new Exception("Produk tidak ditemukan.");
            }

            if ($product['store_id'] !== $storeId) {
                throw new Exception("Anda tidak memiliki hak akses untuk mengedit produk ini.");
            }


            $dataToUpdate = [];

            if (isset($_POST['product_name'])) {
                $product_name = Sanitizer::sanitizeString($_POST['product_name']);

                if (empty($product_name)) throw new Exception("Nama produk tidak boleh kosong.");
                
                if (strlen($product_name) > 200) throw new Exception("Nama produk maks 200 karakter.");
                $dataToUpdate['product_name'] = $product_name;
            }

            if (isset($_POST['price'])) {
                $price = Sanitizer::sanitizeInt($_POST['price']);

                if ($price < 1000) throw new Exception("Harga minimal Rp 1.000.");
                $dataToUpdate['price'] = $price;
            }
            
            if (isset($_POST['stock'])) {
                $stock = Sanitizer::sanitizeInt($_POST['stock']);

                if ($stock < 0) throw new Exception("Stok minimal 0.");
                $dataToUpdate['stock'] = $stock;
            }

            if (isset($_POST['description'])) {

                $dataToUpdate['description'] = Sanitizer::sanitizeRichText($_POST['description']);
            }
            
            if (isset($_POST['category_id'])) {
                $category_id = Sanitizer::sanitizeInt($_POST['category_id']);

                if (empty($category_id)) throw new Exception("Kategori wajib diisi.");
                $dataToUpdate['category_id'] = $category_id;
            }

            $oldImagePath = $product['main_image_path'];
            $newImageUploaded = false;

            if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                
                $uploadDir = BASE_PATH . '/public/uploads/products';
                $dbPathDir = 'uploads/products'; 
                
                $uploadOptions = [
                    'allowedExtensions' => ['jpg', 'jpeg', 'png', 'webp'],
                    'maxSize' => 2 * 1024 * 1024,
                    'optimize' => true,
                    'maxWidth' => 800,
                    'maxHeight' => 800,
                    'quality' => 80
                ];

                $uploadResult = FileUpload::handleUpload(
                    $_FILES['product_image'],
                    $uploadDir,
                    $uploadOptions
                );

                if ($uploadResult['status'] === 'error') {
                    throw new \Exception($uploadResult['message']);
                }
                
                $dataToUpdate['main_image_path'] = $dbPathDir . '/' . $uploadResult['fileName'];
            }

            if (empty($dataToUpdate)) {
                throw new Exception("Tidak ada perubahan data yang terdeteksi.");
            }

            $this->db->beginTransaction();
            $productModel->update($productId, $dataToUpdate, $this->db);
            $this->db->commit();

            if ($newImageUploaded && !empty($oldImagePath)) {
                $baseUploadPath = BASE_PATH . '/public/uploads';
                FileUpload::deleteFile($oldImagePath, $baseUploadPath);
            }

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'message' => 'Produk berhasil diperbarui.'
            ];
            header('Location: /seller/products');
            exit;

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Gagal memperbarui produk: ' . $e->getMessage()
            ];
            header('Location: /seller/products/edit/' . $productId);
            exit;
        }
    }

    public function deleteProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']);
            exit;
        }

        header('Content-Type: application/json');

        $userId = $_SESSION['user_id'] ?? null;
        
        $productId = $_POST['product_id'] ?? null;
        
        $storeModel = new Store($this->db);
        $productModel = new Product($this->db);

        try {
            if (empty($userId) || empty($productId)) {
                throw new Exception("Permintaan tidak valid.", 400);
            }
            
            $productId = Sanitizer::sanitizeInt($productId);
            if (!$productId) {
                throw new Exception("Product ID tidak valid.", 400);
            }

            $currentStore = $storeModel->findByUserId($userId);
            if (!$currentStore) {
                throw new Exception("Toko Anda tidak ditemukan.", 404);
            }
            $storeId = $currentStore['store_id'];

            $product = $productModel->findById($productId);
            if (!$product) {
                throw new Exception("Produk tidak ditemukan.", 404);
            }

            if ($product['store_id'] !== $storeId) {
                throw new Exception("Anda tidak memiliki hak akses untuk menghapus produk ini.", 403);
            }

            $success = $productModel->softDelete($productId, $storeId);

            if (!$success) {
                throw new Exception("Gagal menghapus produk di database.");
            }

            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Produk berhasil dihapus.'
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