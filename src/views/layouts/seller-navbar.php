<?php
/**
 * Seller Navbar Component
 * Displays navigation for seller users with store balance and navigation links
 */

$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['username'] ?? 'Seller';

// Get store information and balance
$storeBalance = 0;
$storeName = '';
if ($isLoggedIn) {
    try {
        $db = \App\Core\Database::getConnection();
        require_once BASE_PATH . '/src/models/Store.php';
        $storeModel = new \App\Models\Store($db);
        $storeData = $storeModel->findByUserId($_SESSION['user_id']);
        $storeBalance = $storeData['balance'] ?? 0;
        $storeName = $storeData['store_name'] ?? '';
    } catch (Exception $e) {
        error_log("Error fetching seller data: " . $e->getMessage());
    }
}

function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
?>

<!-- Load Seller Navbar CSS -->
<link rel="stylesheet" href="/assets/css/components/seller-navbar.css">

<header class="seller-header">
    <div class="seller-header-container">
        <nav class="seller-navbar">
            
            <!-- Brand / Logo -->
            <a href="/seller/dashboard" class="seller-brand">
                <span class="seller-brand-logo">🏪</span>
                <div class="seller-brand-info">
                    <span class="seller-brand-text">nimonspedia</span>
                    <?php if ($storeName): ?>
                    <span class="seller-store-name"><?= htmlspecialchars($storeName) ?></span>
                    <?php endif; ?>
                </div>
            </a>

            <!-- Main Navigation Menu -->
            <div class="seller-nav-menu">
                <a href="/seller/dashboard" 
                   class="seller-nav-link <?= strpos($currentPath, '/seller/dashboard') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="/seller/products" 
                   class="seller-nav-link <?= strpos($currentPath, '/seller/products') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">📦</span>
                    <span class="nav-text">Products</span>
                </a>
                <a href="/seller/orders" 
                   class="seller-nav-link <?= strpos($currentPath, '/seller/orders') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">📋</span>
                    <span class="nav-text">Orders</span>
                </a>
            </div>

            <!-- Spacer -->
            <div class="seller-nav-spacer"></div>

            <!-- Right Side -->
            <div class="seller-navbar-right">
                
                <!-- Store Balance Display -->
                <div class="seller-balance-display" title="Store Balance">
                    <span class="balance-icon">💰</span>
                    <div class="balance-info">
                        <span class="balance-label">Balance</span>
                        <span class="balance-amount"><?= formatRupiah($storeBalance) ?></span>
                    </div>
                </div>

                <!-- User Dropdown -->
                <div class="seller-user-dropdown">
                    <button class="seller-user-btn" id="seller-user-btn" aria-label="User menu">
                        <div class="seller-user-avatar">
                            <?= strtoupper(substr($userName, 0, 1)) ?>
                        </div>
                        <div class="seller-user-info">
                            <span class="seller-user-name"><?= htmlspecialchars($userName) ?></span>
                            <span class="seller-user-role">seller</span>
                        </div>
                        <span class="seller-dropdown-arrow">▼</span>
                    </button>
                    
                    <div class="seller-dropdown-menu" id="seller-dropdown-menu">
                        <a href="/seller/dashboard" class="seller-dropdown-item">
                            <span class="item-icon">🏪</span>
                            <span class="item-text">Store Settings</span>
                        </a>
                        
                        <div class="seller-dropdown-divider"></div>
                        
                        <a href="/logout" class="seller-dropdown-item logout">
                            <span class="item-icon">🚪</span>
                            <span class="item-text">Logout</span>
                        </a>
                    </div>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="seller-mobile-toggle" id="seller-mobile-toggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>

        <!-- Mobile Navigation Drawer -->
        <div class="seller-mobile-nav" id="seller-mobile-nav">
            <div class="seller-mobile-header">
                <div class="seller-mobile-user">
                    <div class="seller-user-avatar">
                        <?= strtoupper(substr($userName, 0, 1)) ?>
                    </div>
                    <div class="seller-user-info">
                        <span class="seller-user-name"><?= htmlspecialchars($userName) ?></span>
                        <span class="seller-user-role">seller</span>
                    </div>
                </div>
                <div class="seller-balance-display">
                    <span class="balance-icon">💰</span>
                    <span class="balance-amount"><?= formatRupiah($storeBalance) ?></span>
                </div>
            </div>

            <nav class="seller-mobile-links">
                <a href="/seller/dashboard" class="seller-mobile-link <?= strpos($currentPath, '/seller/dashboard') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="/seller/products" class="seller-mobile-link <?= strpos($currentPath, '/seller/products') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">📦</span>
                    <span class="nav-text">Products</span>
                </a>
                <a href="/seller/orders" class="seller-mobile-link <?= strpos($currentPath, '/seller/orders') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">📋</span>
                    <span class="nav-text">Orders</span>
                </a>
                
                <div class="seller-mobile-divider"></div>
                
                <a href="/seller/dashboard" class="seller-mobile-link">
                    <span class="item-icon">🏪</span>
                    <span class="item-text">Store Settings</span>
                </a>
                <a href="/profile" class="seller-mobile-link">
                    <span class="item-icon">👤</span>
                    <span class="item-text">My Profile</span>
                </a>
                
                <div class="seller-mobile-divider"></div>
                
                <a href="/logout" class="seller-mobile-link logout">
                    <span class="item-icon">🚪</span>
                    <span class="item-text">Logout</span>
                </a>
            </nav>
        </div>
    </div>
</header>

<!-- Load Seller Navbar JavaScript -->
<script src="/assets/js/components/seller-navbar.js"></script>
