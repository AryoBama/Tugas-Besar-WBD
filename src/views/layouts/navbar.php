<?php
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? 'GUEST';
$userName = $_SESSION['username'] ?? 'User';

// Get cart count for buyer
$cartCount = 0;
if ($isLoggedIn && $userRole === 'BUYER') {
    try {
        require_once BASE_PATH . '/src/models/Cart.php';
        $cartModel = new \App\Models\Cart(\App\Core\Database::getConnection());
        $cartCount = $cartModel->getItemCount($_SESSION['user_id']);
    } catch (Exception $e) {
        error_log("Error fetching cart count: " . $e->getMessage());
    }
}

// Get balance
$userBalance = 0;
if ($isLoggedIn) {
    try {
        $db = \App\Core\Database::getConnection();
        
        if ($userRole === 'BUYER') {
            require_once BASE_PATH . '/src/models/User.php';
            $userModel = new \App\Models\User($db);
            $userData = $userModel->findById($_SESSION['user_id']);
            $userBalance = $userData['balance'] ?? 0;
        } elseif ($userRole === 'SELLER') {
            require_once BASE_PATH . '/src/models/Store.php';
            $storeModel = new \App\Models\Store($db);
            $storeData = $storeModel->findByUserId($_SESSION['user_id']);
            $userBalance = $storeData['balance'] ?? 0;
        }
    } catch (Exception $e) {
        error_log("Error fetching balance: " . $e->getMessage());
    }
}

function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
?>

<!-- Load Navbar CSS -->
<link rel="stylesheet" href="/assets/css/components/navbar.css">
<link rel="stylesheet" href="/assets/css/components/toast.css">
<link rel="stylesheet" href="/assets/css/components/loading-overlay.css">

<header class="main-header">
    <div class="header-container">
        <nav class="navbar">
            
            <!-- Brand / Logo -->
            <a href="<?= $userRole === 'SELLER' ? '/seller/dashboard' : '/' ?>" class="navbar-brand">
                <span class="brand-logo">🏪</span>
                <span class="brand-text">nimonspedia</span>
            </a>

            <!-- Seller Menu -->
            <?php if ($isLoggedIn && $userRole === 'SELLER'): ?>
            <div class="seller-nav-menu">
                <a href="/seller/dashboard" class="seller-nav-link <?= strpos($currentPath, '/seller/dashboard') === 0 ? 'active' : '' ?>">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="/seller/products" class="seller-nav-link <?= strpos($currentPath, '/seller/products') === 0 ? 'active' : '' ?>">
                    <span>📦</span>
                    <span>Products</span>
                </a>
                <a href="/seller/orders" class="seller-nav-link <?= strpos($currentPath, '/seller/orders') === 0 ? 'active' : '' ?>">
                    <span>🛒</span>
                    <span>Orders</span>
                </a>
            </div>
            <div class="nav-spacer"></div>
            <?php endif; ?>

            <!-- Right Side -->
            <div class="navbar-right">
                
                <?php if ($isLoggedIn): ?>
                    
                    <!-- Cart (Buyer Only) -->
                    <?php if ($userRole === 'BUYER'): ?>
                    <a href="/cart" class="cart-link">
                        <span>🛒</span>
                        <span>Cart</span>
                        <?php if ($cartCount > 0): ?>
                        <span class="cart-badge" id="cart-badge"><?= $cartCount > 99 ? '99+' : $cartCount ?></span>
                        <?php else: ?>
                        <span class="cart-badge" id="cart-badge" style="display: none;">0</span>
                        <?php endif; ?>
                    </a>
                    <?php endif; ?>

                    <!-- Balance Display -->
                    <?php if ($userRole === 'BUYER'): ?>
                    <div class="balance-display" id="balance-display" data-role="buyer">
                        <span class="balance-icon">💰</span>
                        <span class="balance-amount"><?= formatRupiah($userBalance) ?></span>
                        <div class="topup-btn">
                            <span>+</span>
                        </div>
                    </div>
                    <?php elseif ($userRole === 'SELLER'): ?>
                    <div class="balance-display" data-role="seller">
                        <span class="balance-icon">💰</span>
                        <span class="balance-amount"><?= formatRupiah($userBalance) ?></span>
                    </div>
                    <?php endif; ?>

                    <!-- User Dropdown -->
                    <div class="user-dropdown">
                        <button class="user-btn" id="user-btn">
                            <div class="user-avatar">
                                <?= strtoupper(substr($userName, 0, 1)) ?>
                            </div>
                            <div class="user-info">
                                <span class="user-name"><?= htmlspecialchars($userName) ?></span>
                                <span class="user-role"><?= strtolower($userRole) ?></span>
                            </div>
                            <span class="dropdown-arrow">▼</span>
                        </button>
                        
                        <div class="dropdown-menu" id="dropdown-menu">
                            <?php if ($userRole === 'BUYER'): ?>
                            <a href="/buyer/profile" class="dropdown-item">
                                <span>👤</span>
                                <span>My Profile</span>
                            </a>
                            <a href="/orders" class="dropdown-item">
                                <span>📋</span>
                                <span>Order History</span>
                            </a>
                            <?php elseif ($userRole === 'SELLER'): ?>
                            <a href="/seller/store-settings" class="dropdown-item">
                                <span>⚙️</span>
                                <span>Store Settings</span>
                            </a>
                            <a href="/profile" class="dropdown-item">
                                <span>👤</span>
                                <span>My Profile</span>
                            </a>
                            <?php endif; ?>
                            
                            <div class="dropdown-divider"></div>
                            
                            <a href="/logout" class="dropdown-item logout">
                                <span>🚪</span>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>

                <?php else: ?>
                    
                    <!-- Guest Actions -->
                    <div class="guest-actions">
                        <a href="/login" class="login-btn">Login</a>
                        <a href="/register" class="register-btn">Register</a>
                    </div>

                <?php endif; ?>
                
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>
    </div>
</header>

<!-- Top-Up Modal (Buyer Only) -->
<?php if ($isLoggedIn && $userRole === 'BUYER'): ?>
<div class="topup-modal" id="topup-modal">
    <div class="topup-content">
        <div class="topup-header">
            <h3>💰 Top-Up Balance</h3>
            <button class="modal-close" id="modal-close-btn">✕</button>
        </div>
        
        <form class="topup-form" id="topup-form">
            <div class="form-group">
                <label for="amount-input">Amount</label>
                <input type="number" 
                       id="amount-input" 
                       class="amount-input" 
                       min="10000" 
                       placeholder="Min. Rp 10,000"
                       required>
            </div>
            
            <div class="quick-amounts">
                <button type="button" class="quick-amount-btn" data-amount="50000">50K</button>
                <button type="button" class="quick-amount-btn" data-amount="100000">100K</button>
                <button type="button" class="quick-amount-btn" data-amount="200000">200K</button>
                <button type="button" class="quick-amount-btn" data-amount="500000">500K</button>
                <button type="button" class="quick-amount-btn" data-amount="1000000">1M</button>
                <button type="button" class="quick-amount-btn" data-amount="2000000">2M</button>
            </div>
            
            <button type="submit" class="submit-topup">Confirm Top-Up</button>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Load Toast JS (global for all pages) -->
<script src="/assets/js/utils/ajax.js"></script>
<script src="/assets/js/components/toast.js"></script>
<script src="/assets/js/components/loading-overlay.js"></script>

<?php if ($isLoggedIn && $userRole === 'BUYER'): ?>
<script src="/assets/js/components/cart-badge.js"></script>
<?php endif; ?>
