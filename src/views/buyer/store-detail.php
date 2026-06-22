<?php
if (!isset($store)) {
    header('Location: /');
    exit;
}

$pageTitle = htmlspecialchars($store['name']) . ' - Nimonspedia';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';
?>

<link rel="stylesheet" href="/assets/css/pages/store-detail.css">

<main class="store-detail-page">
    <section class="store-header">
        <div class="container">
            <div class="store-info-card">
                <div class="store-logo">
                    <?php if (!empty($store['logo_url'])): ?>
                        <img src="<?= htmlspecialchars($store['logo_url']) ?>" 
                             alt="<?= htmlspecialchars($store['name']) ?> Logo">
                    <?php else: ?>
                        <div class="store-logo-placeholder">
                            <?= strtoupper(substr($store['name'], 0, 2)) ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="store-details">
                    <h1 class="store-name"><?= htmlspecialchars($store['name']) ?></h1>
                    
                    <?php if (!empty($store['description'])): ?>
                        <p class="store-description">
                            <?= nl2br(htmlspecialchars($store['description'])) ?>
                        </p>
                    <?php endif; ?>
                    
                    <div class="store-meta">
                        <div class="meta-item">
                            <svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span><?= htmlspecialchars($store['seller_name']) ?></span>
                        </div>
                        
                        <div class="meta-item">
                            <svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                <line x1="3" y1="9" x2="21" y2="9"></line>
                                <line x1="9" y1="21" x2="9" y2="9"></line>
                            </svg>
                            <span id="total-products"><?= $totalProducts ?> Products</span>
                        </div>
                        
                        <div class="meta-item">
                            <svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            </svg>
                            <span>Since <?= date('F Y', strtotime($store['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="products-section">
        <div class="container">
            <div class="search-filter-bar">
                <div class="search-container">
                    <label for="search-input" class="visually-hidden">Search products</label>
                    <input type="text" 
                           id="search-input" 
                           class="search-input" 
                           placeholder="Search products...">
                    <button class="search-button" id="search-button" aria-label="Search products">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </div>

                <button class="filter-toggle" id="filter-toggle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                    </svg>
                    <span>Filters</span>
                </button>
            </div>

            <!-- Filter Overlay (Mobile) -->
            <div class="filter-overlay" id="filter-overlay"></div>

            <div class="content-wrapper">
                <!-- Filter Sidebar -->
                <aside class="filter-sidebar" id="filter-sidebar">
                    <div class="filter-header">
                        <h2>Filter Products</h2>
                        <button class="filter-close" id="filter-close">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>

                    <!-- Category -->
                    <div class="filter-section">
                        <h3 class="filter-title">Category</h3>
                        <div class="filter-options" id="category-filter">
                            <label class="filter-option">
                                <input type="radio" name="category" value="" checked>
                                <span>All Categories</span>
                            </label>
                            <?php foreach ($categories as $category): ?>
                                <label class="filter-option">
                                    <input type="radio" name="category" value="<?= htmlspecialchars($category['name']) ?>">
                                    <span><?= htmlspecialchars($category['name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="filter-section">
                        <h3 class="filter-title">Price Range</h3>
                        <div class="price-inputs">
                            <input type="number" id="min-price" placeholder="Min" min="0">
                            <span>-</span>
                            <input type="number" id="max-price" placeholder="Max" min="0">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="filter-section">
                        <label for="sort-select" class="filter-title">Sort By</label>
                        <select id="sort-select" class="sort-select">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="price-asc">Price: Low to High</option>
                            <option value="price-desc">Price: High to Low</option>
                            <option value="name-asc">Name: A to Z</option>
                            <option value="name-desc">Name: Z to A</option>
                        </select>
                    </div>

                    <!-- Actions -->
                    <div class="filter-actions">
                        <button class="btn-reset" id="reset-filters">Reset</button>
                        <button class="btn-apply" id="apply-filters">Apply</button>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div class="products-content">
                    <div class="results-info">
                        <p id="results-text">Showing <?= $totalProducts ?> product<?= $totalProducts != 1 ? 's' : '' ?></p>
                    </div>

                    <div class="products-grid" id="products-grid">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <div class="product-card" 
                                     data-product-id="<?= $product['id'] ?>"
                                     data-price="<?= $product['price'] ?>"
                                     data-name="<?= htmlspecialchars($product['name']) ?>"
                                     data-category="<?= htmlspecialchars($product['category_name'] ?? '') ?>">
                                    <a href="/product/<?= $product['id'] ?>" class="product-link">
                                        <div class="product-image">
                                            <?php if ($product['image_url']): ?>
                                                <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                                                     alt="<?= htmlspecialchars($product['name']) ?>"
                                                     loading="lazy">
                                            <?php else: ?>
                                                <div class="no-image">No Image</div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="product-info">
                                            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                                            
                                            <?php if ($product['category_name']): ?>
                                                <span class="product-category"><?= htmlspecialchars($product['category_name']) ?></span>
                                            <?php endif; ?>
                                            
                                            <p class="product-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                                            
                                            <div class="product-meta">
                                                <span class="product-stock <?= $product['stock'] <= 0 ? 'out-of-stock' : '' ?>">
                                                    <?= $product['stock'] > 0 ? $product['stock'] . ' in stock' : 'Out of stock' ?>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-products">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <h3>No Products</h3>
                                <p>This store doesn't have any products yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
window.STORE_ID = <?= json_encode($store['id']) ?>;
window.STORE_NAME = <?= json_encode($store['name']) ?>;
</script>

<script src="/assets/js/pages/store-detail.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>