<?php

namespace App\Controllers;


use App\Core\Database;
use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
use App\Utils\Sanitizer;
use Exception;

class ProductController
{
    private Product $productModel;
    private Category $categoryModel;
    private Store $storeModel;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->productModel = new Product($db);
        $this->categoryModel = new Category($db);
        $this->storeModel = new Store($db);
    }


    public function index()
    {
        try {
            $categories = $this->categoryModel->getAll();
            
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $perPage = 20;

            $filters = [
                'search' => $_GET['q'] ?? '',
                'category_id' => isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null,
                'min_price' => isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int)$_GET['min_price'] : null,
                'max_price' => isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int)$_GET['max_price'] : null,
                'sort_by' => 'created_at',
                'sort_order' => 'DESC'
            ];

            // Map sort parameter
            $sort = $_GET['sort'] ?? '';
            switch ($sort) {
                case 'latest':
                    $filters['sort_by'] = 'created_at';
                    $filters['sort_order'] = 'DESC';
                    break;
                case 'price-low':
                    $filters['sort_by'] = 'price';
                    $filters['sort_order'] = 'ASC';
                    break;
                case 'price-high':
                    $filters['sort_by'] = 'price';
                    $filters['sort_order'] = 'DESC';
                    break;
                case 'popular':
                    $filters['sort_by'] = 'created_at'; // Fallback jika tidak ada total_sold
                    $filters['sort_order'] = 'DESC';
                    break;
            }

            // Get paginated products
            $result = $this->productModel->paginate($page, $perPage, $filters);
            
            $productsData = $result['data'] ?? [];
            $totalItems = $result['total'] ?? 0;
            $currentPage = $result['current_page'] ?? $page;
            $totalPages = $result['total_pages'] ?? 1;
            
            // Format products for view
            $products = array_map(function($product) {
                return [
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'price' => $product['price'],
                    'stock' => $product['stock'] ?? 0,
                    'image_url' => $product['main_image_path'],
                    'rating' => 4.5, // Mock data
                    'sold' => rand(10, 1000), // Mock data
                    'store_name' => $product['store_name'] ?? 'Official Store',
                    'is_out_of_stock' => ($product['stock'] ?? 0) == 0
                ];
            }, $productsData);

            $pagination = [
                'current' => $currentPage,
                'total' => $totalPages,
                'items' => $totalItems
            ];

            $pageTitle = 'Katalog Produk';
            $hasSearch = !empty($_GET['q']) || !empty($_GET['category']);

            require BASE_PATH . '/src/views/buyer/home.php';

        } catch (Exception $e) {
            error_log("Error in ProductController::index: " . $e->getMessage());
            
            $categories = [];
            $products = [];
            $pagination = ['current' => 1, 'total' => 1, 'items' => 0];
            $pageTitle = 'Katalog Produk';
            $hasSearch = false;
            
            require BASE_PATH . '/src/views/buyer/home.php';
        }
    }

    public function search()
    {
        
        header('Content-Type: application/json');
        try 
        {
            $searchTerm = $_GET['q'] ?? '';
            if (empty($searchTerm)) {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Kata kunci pencarian tidak boleh kosong',
                    'data' => []
                ]);
                exit;
            }

            $keyword = Sanitizer::sanitizeString($searchTerm);

            if (strlen($keyword) < 2) {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Kata kunci pencarian minimal 2 karakter',
                    'data' => []
                ]);
                exit;
            }

            $products = $this->productModel->search($keyword);

            $results = array_map(function($product) {
                return [
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'description' => substr($product['description'] ?? '', 0, 100),
                    'price' => $product['price'],
                    'price_formatted' => 'Rp ' . number_format($product['price'], 0, ',', '.'),
                    'stock' => $product['stock'],
                    'out_of_stock' => ($product['stock'] <= 0),
                    'image' => $product['main_image_path'] ?? '/assets/images/default-product.jpg',
                    'category' => $product['category_name'] ?? 'Tanpa Kategori',
                    'store_name' => $product['store_name'] ?? '',
                    'url' => '/products/' . $product['product_id']
                ];
            }, $products);

            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Hasil pencarian untuk: ' . $keyword,
                'keyword' => $keyword,
                'count' => count($results),
                'data' => $results
            ]);
        }
        catch (Exception $e) 
        {
            error_log("Error in ProductController::search: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mencari produk: ' . $e->getMessage(),
                'data' => []
            ]);
        }
    
    }

    public function filter ()
    {
        header('Content-Type: application/json');
        try {
            // Ambil parameter
            $search = trim($_GET['search'] ?? '');
            $categoryId = $_GET['category_id'] ?? null;
            $minPrice = $_GET['min_price'] ?? null;
            $maxPrice = $_GET['max_price'] ?? null;
            $sortBy = $_GET['sort_by'] ?? 'created_at';
            $sortOrder = $_GET['sort_order'] ?? 'DESC';
            $inStock = isset($_GET['in_stock']) ? (bool)$_GET['in_stock'] : false;

            // Sanitize inputs (sama seperti di filter())
            if ($categoryId !== null && $categoryId !== '' && $categoryId !== 'all') {
                $categoryId = Sanitizer::sanitizeInt($categoryId);
                if ($categoryId <= 0) $categoryId = null;
            } else {
                $categoryId = null;
            }

            if ($minPrice !== null && $minPrice !== '') {
                $minPrice = max(0, (int)$minPrice);
            } else {
                $minPrice = null;
            }

            if ($maxPrice !== null && $maxPrice !== '') {
                $maxPrice = max(0, (int)$maxPrice);
                if ($minPrice !== null && $maxPrice < $minPrice) {
                    $maxPrice = null;
                }
            } else {
                $maxPrice = null;
            }

            $allowedSortBy = ['created_at', 'updated_at', 'price', 'product_name', 'stock'];
            if (!in_array($sortBy, $allowedSortBy)) {
                $sortBy = 'created_at';
            }
            
            $sortOrder = strtoupper($sortOrder);
            if (!in_array($sortOrder, ['ASC', 'DESC'])) {
                $sortOrder = 'DESC';
            }

            // Build filters
            $filters = [
                'search' => $search,
                'category_id' => $categoryId,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort_by' => $sortBy,
                'sort_order' => $sortOrder,
                'in_stock' => $inStock
            ];

            $products = $this->productModel->filter($filters);

            // Format products
            $formattedProducts = array_map(function($product) {
                return [
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'description' => isset($product['description']) ? substr($product['description'], 0, 100) . '...' : '',
                    'price' => $product['price'],
                    'price_formatted' => 'Rp ' . number_format($product['price'], 0, ',', '.'),
                    'stock' => $product['stock'],
                    'out_of_stock' => ($product['stock'] <= 0),
                    'image' => $product['main_image_path'] ?? '/assets/images/default-product.jpg',
                    'category' => $product['category_name'] ?? 'Tanpa Kategori',
                    'category_id' => $product['category_id'] ?? null,
                    'store_name' => $product['store_name'] ?? '',
                    'store_id' => $product['store_id'] ?? null,
                    'url' => '/products/' . $product['product_id']
                ];
            }, $products);

            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Filter berhasil diterapkan',
                'count' => count($formattedProducts),
                'data' => $formattedProducts,
                'filters' => $filters
            ]);

        } catch (Exception $e) {
            error_log("Error in ProductController::filter: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Filter gagal: ' . $e->getMessage(),
                'data' => []
            ]);
        }
    }



   public function show(array $params = [])
    {
        try {
            // Extract ID from params array
            $productId = $params['id'] ?? $params['productId'] ?? null;

            error_log("ProductController::show - Received params: " . json_encode($params));
            error_log("ProductController::show - Product ID: {$productId}");

            // Validate product ID
            if (!$productId) {
                error_log("ProductController::show - ERROR: Product ID is missing");
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'message' => 'ID Produk tidak valid'
                ];
                header('Location: /');
                exit;
            }

            // Sanitize dan convert to integer
            $productId = (int) Sanitizer::sanitizeInt($productId);

            if ($productId <= 0) {
                error_log("ProductController::show - ERROR: Invalid product ID: {$productId}");
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'message' => 'ID Produk tidak valid'
                ];
                header('Location: /');
                exit;
            }

            error_log("ProductController::show - Loading product ID: {$productId}");

            // Get product details
            $product = $this->productModel->findById($productId);

            if (!$product) {
                error_log("ProductController::show - ERROR: Product not found: {$productId}");
                
                // Set 404 status dan tampilkan halaman error
                http_response_code(404);
                $message = 'Produk tidak ditemukan';
                $pageTitle = '404 - Produk Tidak Ditemukan';
                require BASE_PATH . '/src/views/errors/404.php';
                exit;
            }

            // Check if product is deleted
            if (isset($product['deleted_at']) && $product['deleted_at'] !== null) {
                error_log("ProductController::show - ERROR: Product is deleted: {$productId}");
                $_SESSION['flash_message'] = [
                    'type' => 'error',
                    'message' => 'Produk tidak tersedia'
                ];
                header('Location: /');
                exit;
            }

            error_log("ProductController::show - SUCCESS: Product found: " . $product['product_name']);

            // Get store information
            $store = null;
            if (isset($product['store_id']) && $product['store_id']) {
                $store = $this->storeModel->findById($product['store_id']);
                error_log("ProductController::show - Store loaded: " . ($store['store_name'] ?? 'Unknown'));
            }

            // Get category information
            $categories = [];
            if (isset($product['category_id']) && $product['category_id']) {
                $category = $this->categoryModel->findById($product['category_id']);
                if ($category) {
                    $categories[] = $category;
                }
                error_log("ProductController::show - Category loaded: " . ($category['name'] ?? 'Unknown'));
            }

            // Get related products (same category, max 8)
            $relatedProducts = [];
            if (isset($product['category_id']) && $product['category_id']) {
                try {
                    $allRelated = $this->productModel->getByCategory(
                        $productId, 
                        $product['category_id'], 
                        8
                    );
                    
                    // Format related products
                    $relatedProducts = array_map(function($p) {
                        return [
                            'product_id' => $p['product_id'],
                            'product_name' => $p['product_name'],
                            'price' => $p['price'],
                            'stock' => $p['stock'] ?? 0,
                            'main_image_path' => $p['main_image_path'],
                            'store_name' => $p['store_name'] ?? 'Unknown Store',
                            'out_of_stock' => ($p['stock'] ?? 0) <= 0,
                            'price_formatted' => 'Rp ' . number_format($p['price'], 0, ',', '.')
                        ];
                    }, $allRelated);
                    
                    error_log("ProductController::show - Related products count: " . count($relatedProducts));
                } catch (Exception $e) {
                    error_log("ProductController::show - ERROR loading related products: " . $e->getMessage());
                }
            }

            // Format product data untuk view
            $product['price_formatted'] = 'Rp ' . number_format($product['price'], 0, ',', '.');
            $product['out_of_stock'] = ($product['stock'] ?? 0) <= 0;
            $product['stock_status'] = ($product['stock'] ?? 0) > 0 ? 'Tersedia' : 'Stok Habis';
            $product['stock_class'] = ($product['stock'] ?? 0) > 0 ? 'text-success' : 'text-danger';

            // Product images (untuk gallery)
            $images = [
                [
                    'image_path' => $product['main_image_path'],
                    'is_main' => true
                ]
            ];

            // Check user login status
            $isLoggedIn = isset($_SESSION['user_id']);
            $userRole = $_SESSION['role'] ?? null;
            $userId = $_SESSION['user_id'] ?? null;

            // Check if user is the owner
            $isOwner = false;
            if ($isLoggedIn && $userRole === 'SELLER' && $store) {
                $userStore = $this->storeModel->findByUserId($userId);
                if ($userStore && $userStore['store_id'] === $store['store_id']) {
                    $isOwner = true;
                }
            }

            // Prepare data for view
            $data = [
                'product' => $product,
                'store' => $store,
                'categories' => $categories,
                'images' => $images,
                'relatedProducts' => $relatedProducts,
                'isLoggedIn' => $isLoggedIn,
                'userRole' => $userRole,
                'isOwner' => $isOwner,
                'pageTitle' => $product['product_name'] . ' - nimonspedia',
                'page_title' => $product['product_name'] . ' - Detail Produk'
            ];

            // Extract data untuk view
            extract($data);

            error_log("ProductController::show - SUCCESS: Loading view");

            // Load view
            require BASE_PATH . '/src/views/buyer/product-detail.php';
            
        } catch (Exception $e) {
            error_log("ProductController::show - EXCEPTION: " . $e->getMessage());
            error_log("ProductController::show - Stack trace: " . $e->getTraceAsString());

            // Tampilkan error page
            http_response_code(500);
            $message = 'Terjadi kesalahan saat memuat produk';
            $pageTitle = '500 - Server Error';
            
            if (file_exists(BASE_PATH . '/src/views/errors/500.php')) {
                require BASE_PATH . '/src/views/errors/500.php';
            } else {
                echo "<h1>500 - Server Error</h1>";
                echo "<p>Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "</p>";
                echo "<a href='/'>Kembali ke Beranda</a>";
            }
            exit;
        }
    }

  
    public function apiIndex()
        {
            header('Content-Type: application/json');
            
            try {
                $query = $_GET['q'] ?? '';
                $category = $_GET['category'] ?? '';
                $minPrice = $_GET['min_price'] ?? null;
                $maxPrice = $_GET['max_price'] ?? null;
                $sort = $_GET['sort'] ?? '';
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $perPage = 24;

                $filters = [
                    'search' => $query,
                    'category_id' => $category !== '' ? (int)$category : null,
                    'min_price' => $minPrice ? (int)$minPrice : null,
                    'max_price' => $maxPrice ? (int)$maxPrice : null,
                    'sort_by' => 'created_at',
                    'sort_order' => 'DESC'
                ];

                switch ($sort) {
                    case 'latest':
                        $filters['sort_by'] = 'created_at';
                        $filters['sort_order'] = 'DESC';
                        break;
                    case 'price-low':
                        $filters['sort_by'] = 'price';
                        $filters['sort_order'] = 'ASC';
                        break;
                    case 'price-high':
                        $filters['sort_by'] = 'price';
                        $filters['sort_order'] = 'DESC';
                        break;
                }

                $result = $this->productModel->paginate($page, $perPage, $filters);
                
                $productsData = $result['data'] ?? [];
                $totalItems = $result['total'] ?? 0;
                $currentPage = $result['current_page'] ?? $page;
                $totalPages = $result['total_pages'] ?? 1;
                
                $products = array_map(function($product) {
                    return [
                        'product_id' => $product['product_id'],
                        'product_name' => $product['product_name'],
                        'price' => $product['price'],
                        'stock' => $product['stock'] ?? 0,
                        'image_url' => $product['main_image_path'],
                        'rating' => 4.5,
                        'sold' => rand(10, 1000),
                        'store_name' => $product['store_name'] ?? 'Unknown',
                        'is_out_of_stock' => ($product['stock'] ?? 0) == 0
                    ];
                }, $productsData);

                echo json_encode([
                    'success' => true,
                    'products' => $products,
                    'pagination' => [
                        'current' => $currentPage,
                        'total' => $totalPages,
                        'items' => $totalItems
                    ]
                ]);

            } catch (\Exception $e) {
                error_log("Error in ProductController::apiIndex: " . $e->getMessage());
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Error loading products',
                    'products' => [],
                    'pagination' => ['current' => 1, 'total' => 1, 'items' => 0]
                ]);
            }
        }

        /**
         * API: Search suggestions with debounce
         */
        public function apiSuggestions()
        {
            header('Content-Type: application/json');
            
            try {
                $query = $_GET['q'] ?? '';
                
                if (strlen($query) < 2) {
                    echo json_encode(['success' => true, 'suggestions' => []]);
                    return;
                }

                $products = $this->productModel->search($query);
                
                $suggestions = array_slice(array_map(function($product) {
                    return [
                        'text' => $product['product_name'],
                        'type' => 'product',
                        'icon' => '🔍',
                        'price' => $product['price']
                    ];
                }, $products), 0, 5); // Limit to 5 suggestions
                
                echo json_encode([
                    'success' => true,
                    'suggestions' => $suggestions
                ]);

            } catch (\Exception $e) {
                error_log("Error in apiSuggestions: " . $e->getMessage());
                echo json_encode(['success' => false, 'suggestions' => []]);
            }
        }
    


}