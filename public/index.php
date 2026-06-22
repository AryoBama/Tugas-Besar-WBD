<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if we're running from the correct directory
if (!file_exists(__DIR__ . '/../src/autoload.php')) {
    die('Please run from the correct directory');
}

require_once __DIR__ . '/../src/autoload.php';

use App\Core\Router;

// Initialize router
$router = new Router();

// Home page routing berdasarkan role
// $router->get('/', function() {
//     if (isset($_SESSION['user_id'])) {
//         if ($_SESSION['role'] === 'SELLER') {
//             header('Location: /seller/dashboard');
//             exit;
//         } 
//     }
//     // Untuk guest, tampilkan home page yang mirip dengan buyer
//     header('Location: /');
    
// });
$authMiddleware = ['\App\Middlewares\AuthMiddleware'];

$buyerMiddlewares = [
    '\App\Middlewares\AuthMiddleware',
    ['\App\Middlewares\RoleMiddleware', 'BUYER']
];
$router->get('/', ['App\Controllers\BuyerController', 'index']);
$router->get('/product/{id}', ['App\Controllers\ProductController', 'show']);  // Singular
$router->get('/products/{id}', ['App\Controllers\ProductController', 'show']); // Plural (backward compatibility)

$router->get('/store/{id}', ['App\Controllers\StoreController', 'show']);
$router->get('/stores/{id}', ['App\Controllers\StoreController', 'show']); // Alternative URL

// API Routes for AJAX 
$router->get('/api/products', ['App\Controllers\ProductController', 'apiIndex']);
$router->get('/api/search/suggestions', ['App\Controllers\ProductController', 'apiSuggestions']);

$router->get('/cart', ['App\Controllers\CartController', 'index']);
$router->post('/cart/add', ['App\Controllers\CartController', 'add']);
$router->post('/cart/update', ['App\Controllers\CartController', 'update']);
$router->post('/cart/delete', ['App\Controllers\CartController', 'delete']);
$router->get('/cart/count', ['App\Controllers\CartController', 'getCount']);

// Buyer home page
$router->get('/buyer/home', function() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
        header('Location: /login');
        exit;
    }
    require BASE_PATH . '/src/views/buyer/home.php';
});

$router->get('/register', function() {require BASE_PATH . '/src/views/auth/register.php';});
$router->post('/register', ['App\Controllers\AuthController', 'register']);
$router->post('/api/check-email', ['App\Controllers\AuthController', 'checkEmail']);
$router->get('/register/store', function() {require BASE_PATH . '/src/views/auth/store-register.php';});
$router->post('/register/store', ['App\Controllers\AuthController', 'registerStore']);
$router->get('/login', function() {require BASE_PATH . '/src/views/auth/login.php';});
$router->post('/login', ['App\Controllers\AuthController', 'login']);
$router->get('/logout', ['App\Controllers\AuthController', 'logout']);

//------------------------- Profile Controller -------------------------//
// Routes yang membutuhkan autentikasi

// Redirect /profile to /buyer/profile for buyers
$router->get('/profile', function() {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'BUYER') {
        header('Location: /buyer/profile');
        exit;
    }
    require BASE_PATH . '/src/views/profile.php';
}, $authMiddleware);

$router->post('/profile/update', ['App\Controllers\ProfileController', 'update'], $authMiddleware);



//------------------------- Buyer Controller -------------------------//
// Routes with AuthMiddleware and RoleMiddleware for buyer


$router->get('/buyer/profile', ['App\Controllers\BuyerController', 'showProfile'], $buyerMiddlewares);
$router->post('/buyer/profile/update', ['App\Controllers\BuyerController', 'updateProfile'], $buyerMiddlewares);
$router->post('/buyer/profile/update-password', ['App\Controllers\ProfileController', 'updatePassword'], $buyerMiddlewares);
$router->get('/buyer/profile/get-address', ['App\Controllers\ProfileController', 'getAddress'], $buyerMiddlewares);
$router->post('/buyer/profile/update-address', ['App\Controllers\ProfileController', 'updateAddress'], $buyerMiddlewares);
$router->get('/buyer/profile/address', ['App\Controllers\BuyerController', 'showProfile'], $buyerMiddlewares);
$router->post('/buyer/profile/change-password', ['App\Controllers\BuyerController', 'changePassword'], $buyerMiddlewares);
$router->post('/buyer/profile/top-up', ['App\Controllers\BuyerController', 'topUpBalance'], $buyerMiddlewares);
$router->get('/buyer/balance', ['App\Controllers\BuyerController', 'showBalance'], $buyerMiddlewares);

// API endpoint for top-up (AJAX)
$router->post('/api/balance/topup', ['App\Controllers\BuyerController', 'apiTopUp'], $buyerMiddlewares);

$router->get('/logout', ['App\Controllers\AuthController', 'logout']);


//------------------------- Seller Controller -------------------------//
// Routes dengan AuthMiddleware dan RoleMiddleware untuk seller
$sellerMiddlewares = [
    '\App\Middlewares\AuthMiddleware',
    ['\App\Middlewares\RoleMiddleware', 'SELLER']
];

$router->get('/seller/dashboard', ['App\Controllers\SellerController', 'dashboard'], $sellerMiddlewares);
$router->post('/seller/store', ['App\Controllers\SellerController', 'updateStore'], $sellerMiddlewares);
$router->get('/seller/products', ['App\Controllers\SellerController', 'showProducts'], $sellerMiddlewares);
$router->get('/seller/products/create', ['App\Controllers\SellerController', 'showAddProduct'], $sellerMiddlewares);
$router->post('/seller/products/create', ['App\Controllers\SellerController', 'storeProduct'], $sellerMiddlewares);
$router->get('/seller/products/edit/{productId}', ['App\Controllers\SellerController', 'showEditProduct'], $sellerMiddlewares);
$router->post('/seller/products/edit/{productId}', ['App\Controllers\SellerController', 'updateProduct'], $sellerMiddlewares);
$router->post('/seller/products/delete', ['App\Controllers\SellerController', 'deleteProduct'], $sellerMiddlewares);

//------------------------- Order Controller -------------------------//
// Buyer order routes with buyer middleware
$router->get('/checkout', ['App\Controllers\OrderController', 'showCheckout'], $buyerMiddlewares);
$router->post('/process-checkout', ['App\Controllers\OrderController', 'processCheckout'], $buyerMiddlewares);
$router->get('/orders', ['App\Controllers\OrderController', 'buyerOrders'], $buyerMiddlewares);
$router->post('/order/confirm', ['App\Controllers\OrderController', 'confirmReceived'], $buyerMiddlewares);

// Seller order routes with seller middleware
$router->get('/seller/orders', ['App\Controllers\OrderController', 'sellerOrders'], $sellerMiddlewares);
$router->get('/order/detail/{orderId}', ['App\Controllers\OrderController', 'getOrderDetail'], $authMiddleware);
$router->post('/order/reject', ['App\Controllers\OrderController', 'rejectOrder'], $sellerMiddlewares);
$router->post('/order/approve', ['App\Controllers\OrderController', 'approveOrder'], $sellerMiddlewares);
$router->post('/order/delivery', ['App\Controllers\OrderController', 'setDelivery'], $sellerMiddlewares);

// Dispatch router
$router->dispatch();
?>