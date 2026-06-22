<?php

use App\Utils\Helpers;

$pageTitle = 'Nimonspedia';
$categories = $categories ?? [];
$products = $products ?? [];
$paginationData = $pagination ?? ['current' => 1, 'total' => 1, 'items' => 0];
require_once BASE_PATH . '/src/views/layouts/header.php';
require_once BASE_PATH . '/src/views/layouts/navbar.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - nimonspedia</title>
    
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/components/navbar.css">
    <link rel="stylesheet" href="/assets/css/components/product-card.css">
    <link rel="stylesheet" href="/assets/css/components/filter.css">
    <link rel="stylesheet" href="/assets/css/components/toast.css">
    <link rel="stylesheet" href="/assets/css/components/pagination.css">
    <link rel="stylesheet" href="/assets/css/pages/home.css">
</head>
<body>

    <main class="homepage-container">
        
        <!-- Hero Banner -->
        <section class="hero-banner">
            <div class="container">
                <div class="banner-content">
                    <h1 class="banner-title">Temukan Produk Terbaik dari Berbagai Toko</h1>
                    <p class="banner-subtitle">Belanja mudah, aman, dan terpercaya</p>
                    
                    <!-- Search Box -->
                    <form class="search-box search-container" method="GET" action="">
                        <div class="search-wrapper">
                            <input 
                                type="text" 
                                name="q"
                                class="search-input" 
                                placeholder="Cari produk yang kamu inginkan..."
                                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                                autocomplete="off"
                            >
                            <button type="submit" class="search-btn">
                                <span class="search-icon">🔍</span>
                                <span>Cari</span>
                            </button>
                        </div>
                        <!-- Search suggestions dropdown will be inserted here by JS -->
                    </form>
                </div>
            </div>
        </section>

        <!-- Category Pills -->
        <?php if (!empty($categories)): ?>
        <section class="category-section">
            <div class="container">
                <div class="category-scroll">
                    <!-- All Categories -->
                    <a href="/" 
                       class="category-pill <?= empty($_GET['category']) && empty($_GET['categories']) ? 'active' : '' ?>">
                        <span class="cat-emoji">📦</span>
                        <span class="cat-label">Semua</span>
                    </a>
                    
                    <!-- Category Loop -->
                    <?php foreach ($categories as $category): ?>
                    <a href="/?category=<?= urlencode($category['category_id']) ?>" 
                       class="category-pill <?= (isset($_GET['category']) && $_GET['category'] == $category['category_id'] && !isset($_GET['categories'])) ? 'active' : '' ?>">
                        <span class="cat-emoji"><?= getCategoryEmoji($category['category_name'] ?? $category['name']) ?></span>
                        <span class="cat-label"><?= htmlspecialchars($category['category_name'] ?? $category['name']) ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Main Product Area -->
        <section class="product-discovery">
            <div class="container">
                <div class="discovery-layout">
                    
                    <!-- Filter Sidebar -->
                    <aside class="filter-panel" id="filterPanel">
                        <div class="filter-header">
                            <h2 class="filter-heading">Filter</h2>
                            <div style="display: flex; gap: 12px; align-items: center;">
                                <button class="filter-reset-btn" id="resetBtn">Reset Semua</button>
                                <button class="filter-close-btn" id="filterCloseBtn" type="button" aria-label="Tutup Filter"></button>
                            </div>
                        </div>

                        <!-- Category Filter -->
                        <div class="filter-section">
                            <h4 class="filter-section-title">Kategori</h4>
                            <div class="filter-items">
                                <?php foreach ($categories as $cat): ?>
                                <label class="filter-checkbox">
                                    <input type="checkbox" name="cat" value="<?= $cat['category_id'] ?>" class="filter-input category-filter">
                                    <span class="checkbox-label"><?= htmlspecialchars($cat['category_name'] ?? $cat['name']) ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Price Range Filter -->
                        <div class="filter-section">
                            <h4 class="filter-section-title">Rentang Harga</h4>
                            <div class="price-range-inputs">
                                <input type="number" placeholder="Min" id="minPrice" class="price-input" min="0">
                                <span class="price-divider">—</span>
                                <input type="number" placeholder="Max" id="maxPrice" class="price-input" min="0">
                            </div>
                        </div>

                        <div class="filter-actions">
                            <button class="filter-apply-btn" id="applyFilterBtn">
                                Terapkan Filter
                            </button>
                        </div>
                    </aside>

                    <!-- Products Main Area -->
                    <div class="products-area">
                        
                        <!-- Mobile Filter Toggle -->
                        <div class="mobile-toolbar">
                            <button class="mobile-filter-btn" id="filterToggleBtn">
                                <svg width="18" height="18" fill="currentColor"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
                                Filter
                            </button>
                            <select class="mobile-sort" id="mobileSortSelect">
                                <option value="">Urutkan</option>
                                <option value="latest">Terbaru</option>
                                <option value="price-low">Termurah</option>
                                <option value="price-high">Termahal</option>
                                <option value="popular">Populer</option>
                            </select>
                        </div>

                        <!-- Desktop Toolbar -->
                        <div class="desktop-toolbar">
                            <div class="result-info">
                                <span class="result-count" id="resultCount"><?= count($products) ?></span> 
                                dari <strong><?= $paginationData['items'] ?></strong> produk
                                <span style="margin-left: 16px; color: #6b7280;">Product per Page:</span>
                                <label for="perPageSelect" class="visually-hidden">Jumlah produk per halaman</label>
                                <select class="per-page-select" id="perPageSelect">
                                    <option value="4" <?= ($paginationData['per_page'] ?? 12) == 4 ? 'selected' : '' ?>>4</option>
                                    <option value="8" <?= ($paginationData['per_page'] ?? 12) == 8 ? 'selected' : '' ?>>8</option>
                                    <option value="12" <?= ($paginationData['per_page'] ?? 12) == 12 ? 'selected' : '' ?>>12</option>
                                    <option value="20" <?= ($paginationData['per_page'] ?? 12) == 20 ? 'selected' : '' ?>>20</option>
                                </select>
                            </div>
                            <div class="sort-controls">
                                <label class="sort-label" for="sortSelect">Urutkan:</label>
                                <select class="sort-dropdown" id="sortSelect">
                                    <option value="">Relevan</option>
                                    <option value="latest">Terbaru</option>
                                    <option value="price-low">Harga: Rendah ke Tinggi</option>
                                    <option value="price-high">Harga: Tinggi ke Rendah</option>
                                    <option value="popular">Terpopuler</option>
                                </select>
                            </div>
                        </div>
                        <div class="skeleton-grid" id="skeletonLoader" style="display: none;">
                            <?php for ($i = 0; $i < 12; $i++): ?>
                            <div class="skeleton-card">
                                <div class="skeleton-image"></div>
                                <div class="skeleton-text skeleton-title"></div>
                                <div class="skeleton-text skeleton-price"></div>
                                <div class="skeleton-text skeleton-store"></div>
                            </div>
                            <?php endfor; ?>
                        </div>

                        <!-- Products Grid -->
                        <div class="products-grid" id="productsGrid">
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $product): ?>
                                    <article class="product-item <?= ($product['stock'] ?? 0) <= 0 ? 'out-of-stock' : '' ?>">
                                        <a href="/products/<?= $product['product_id'] ?>" class="product-card-link">
                                            <div class="product-img-container">
                                                <img src="/<?= $product['image_url'] ?>" 
                                                     alt="<?= htmlspecialchars($product['product_name']) ?>"
                                                     class="product-img">
                                                
                                                <?php if (($product['stock'] ?? 0) <= 0): ?>
                                                <span class="stock-badge">Stok Habis</span>
                                                <?php elseif (($product['discount'] ?? 0) > 0): ?>
                                                <span class="discount-tag"><?= $product['discount'] ?>%</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="product-details">
                                                <h3 class="product-title"><?= htmlspecialchars($product['product_name']) ?></h3>
                                                <div class="product-pricing">
                                                    <span class="product-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                                                </div>
                                                
                                                <?php if (($product['stock'] ?? 0) <= 0): ?>
                                                <div class="stock-info out">Tidak Tersedia</div>
                                                <?php elseif (($product['stock'] ?? 0) < 10): ?>
                                                <div class="stock-info low">Stok: <?= $product['stock'] ?></div>
                                                <?php endif; ?>

                                                <div class="product-extras">
                                                    <?php if (($product['rating'] ?? 0) > 0): ?>
                                                    <span class="product-rating">★ <?= number_format($product['rating'], 1) ?></span>
                                                    <?php endif; ?>
                                                    <span class="product-sold"><?= formatSoldCount($product['sold'] ?? 0) ?></span>
                                                </div>
                                                <div class="product-merchant">
                                                    <span class="merchant-name"><?= htmlspecialchars($product['store_name'] ?? '') ?></span>
                                                </div>
                                            </div>
                                        </a>
                                    </article>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="empty-results">
                                    <div class="empty-icon">🔍</div>
                                    <h3>Produk tidak ditemukan</h3>
                                    <p>Coba kata kunci atau filter lain</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Loading Indicator -->
                        <div class="loading-indicator" id="loadingIndicator" style="display:none;">
                            <div class="spinner-circle"></div>
                            <span>Memuat...</span>
                        </div>

                        <!-- Pagination -->
                        <?php if ($pagination['total'] > 1): ?>
                        <div class="pagination-container" id="paginationNav">
                            <div class="pagination">
                                <?php
                                $currentParams = $_GET;
                                $currentParams['per_page'] = $paginationData['per_page'] ?? 12;
                            
                                if ($pagination['current'] > 1):
                                    $currentParams['page'] = $pagination['current'] - 1;
                                    $prevUrl = '?' . http_build_query($currentParams);
                                ?>
                                <a href="<?= $prevUrl ?>" class="pagination-btn page-prev">
                                    <span>←</span>
                                    <span>Sebelumnya</span>
                                </a>
                                <?php endif; ?>

                                <!-- Page Numbers -->
                                <div class="pagination-numbers">
                                    <?php
                               
                                    $startPage = max(1, $pagination['current'] - 2);
                                    $endPage = min($pagination['total'], $pagination['current'] + 2);
                                    
                                    if ($startPage > 1):
                                        $currentParams['page'] = 1;
                                        $firstUrl = '?' . http_build_query($currentParams);
                                    ?>
                                    <a href="<?= $firstUrl ?>" class="pagination-number page-num">1</a>
                                    <?php if ($startPage > 2): ?>
                                    <span class="pagination-ellipsis">...</span>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = $startPage; $i <= $endPage; $i++):
                                        $currentParams['page'] = $i;
                                        $pageUrl = '?' . http_build_query($currentParams);
                                    ?>
                                    <a href="<?= $pageUrl ?>" 
                                       class="pagination-number page-num <?= $i === $pagination['current'] ? 'active' : '' ?>"
                                       data-page="<?= $i ?>">
                                        <?= $i ?>
                                    </a>
                                    <?php endfor; ?>
                                    
                                    <?php if ($endPage < $pagination['total']): ?>
                                        <?php if ($endPage < $pagination['total'] - 1): ?>
                                        <span class="pagination-ellipsis">...</span>
                                        <?php endif; ?>
                                        <?php
                                        $currentParams['page'] = $pagination['total'];
                                        $lastUrl = '?' . http_build_query($currentParams);
                                        ?>
                                        <a href="<?= $lastUrl ?>" class="pagination-number page-num"><?= $pagination['total'] ?></a>
                                    <?php endif; ?>
                                </div>

                                <?php if ($pagination['current'] < $pagination['total']):
                                    $currentParams['page'] = $pagination['current'] + 1;
                                    $nextUrl = '?' . http_build_query($currentParams);
                                ?>
                                <a href="<?= $nextUrl ?>" class="pagination-btn page-next">
                                    <span>Selanjutnya</span>
                                    <span>→</span>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </section>

    </main>
    <div class="filter-backdrop" id="filterBackdrop"></div>

    

    <script src="/assets/js/components/search.js"></script>
  
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/components/pagination.js"></script>
    <script src="/assets/js/pages/home.js"></script>

    <?php Helpers::showToast()?>
</body>
</html>

<?php
function getCategoryEmoji($name) {
    $map = [
        'Elektronik' => '📱', 'Fashion' => '👗', 'Makanan' => '🍔',
        'Kecantikan' => '💄', 'Olahraga' => '⚽', 'Buku' => '📚'
    ];
    return $map[$name] ?? '📦';
}

function formatSoldCount($count) {
    if ($count >= 1000) return round($count/1000, 1) . 'rb';
    return $count . ' terjual';
}
?>
