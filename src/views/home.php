<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="home-container">
    <div class="container">
        <div class="home-layout">
            <!-- SIDEBAR FILTER -->
            <aside class="filter-sidebar">
                <!-- CATEGORIES FILTER -->
                <div class="filter-section">
                    <h3>📂 Kategori Produk</h3>
                    <div class="category-filters">
                        <?php foreach ($categories as $category): ?>
                            <div class="category-item">
                                <input 
                                    type="checkbox" 
                                    class="category-filter-checkbox" 
                                    id="category-<?= $category['category_id'] ?>"
                                    value="<?= $category['category_id'] ?>"
                                    <?= in_array($category['category_id'], $_GET['category'] ?? []) ? 'checked' : '' ?>
                                >
                                <label for="category-<?= $category['category_id'] ?>">
                                    <span><?= htmlspecialchars($category['name']) ?></span>
                                    <span class="category-count"><?= $category['product_count'] ?? 0 ?></span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- PRICE RANGE FILTER -->
                <div class="filter-section">
                    <h3>💰 Rentang Harga</h3>
                    <div class="price-filter">
                        <div class="price-inputs">
                            <div class="price-input-group">
                                <label for="min-price">Harga Min</label>
                                <div class="price-input-wrapper">
                                    <input 
                                        type="text" 
                                        id="min-price" 
                                        placeholder="0"
                                        value="<?= isset($_GET['min_price']) ? number_format($_GET['min_price'], 0, ',', '.') : '' ?>"
                                    >
                                </div>
                            </div>
                            <div class="price-input-group">
                                <label for="max-price">Harga Max</label>
                                <div class="price-input-wrapper">
                                    <input 
                                        type="text" 
                                        id="max-price" 
                                        placeholder="999.999.999"
                                        value="<?= isset($_GET['max_price']) ? number_format($_GET['max_price'], 0, ',', '.') : '' ?>"
                                    >
                                </div>
                            </div>
                        </div>
                        <button type="button" id="apply-filter-btn" class="filter-apply-btn">
                            <span>✓</span> Terapkan Filter
                        </button>
                    </div>
                </div>

                <!-- RESET BUTTON -->
                <?php if (!empty($_GET['category']) || !empty($_GET['min_price']) || !empty($_GET['max_price'])): ?>
                <button type="button" id="reset-filter-btn" class="filter-reset-btn">
                    Reset Semua Filter
                </button>
                <?php endif; ?>
            </aside>

            <!-- MAIN CONTENT -->
            <main class="products-main">
                <!-- Filter Summary & Sort -->
                <div class="products-header">
                    <div class="products-info">
                        <h2>Semua Produk</h2>
                        <p>Menampilkan <?= $pagination['total'] ?> produk</p>
                    </div>
                    <div class="sort-controls">
                        <select id="sort-select" class="sort-select">
                            <option value="latest" <?= ($_GET['sort'] ?? 'latest') === 'latest' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="price-low" <?= ($_GET['sort'] ?? '') === 'price-low' ? 'selected' : '' ?>>Harga Terendah</option>
                            <option value="price-high" <?= ($_GET['sort'] ?? '') === 'price-high' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        </select>
                    </div>
                </div>

                <!-- Active Filters Tags -->
                <?php if (!empty($_GET['category']) || !empty($_GET['min_price']) || !empty($_GET['max_price'])): ?>
                <div class="active-filters">
                    <?php if (!empty($_GET['category'])): 
                        foreach ($_GET['category'] as $catId):
                            $cat = array_filter($categories, fn($c) => $c['category_id'] == $catId);
                            $cat = reset($cat);
                            if ($cat):
                    ?>
                        <span class="filter-tag">
                            <?= htmlspecialchars($cat['name']) ?>
                            <button onclick="window.location.href='?category=<?= implode('&category=', array_diff($_GET['category'], [$catId])) ?>'">×</button>
                        </span>
                    <?php endif; endforeach; endif; ?>
                    
                    <?php if (!empty($_GET['min_price'])): ?>
                        <span class="filter-tag">
                            Min: Rp <?= number_format($_GET['min_price'], 0, ',', '.') ?>
                            <button onclick="removeFilter('min_price')">×</button>
                        </span>
                    <?php endif; ?>
                    
                    <?php if (!empty($_GET['max_price'])): ?>
                        <span class="filter-tag">
                            Max: Rp <?= number_format($_GET['max_price'], 0, ',', '.') ?>
                            <button onclick="removeFilter('max_price')">×</button>
                        </span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Products Grid -->
                <div class="products-grid" id="products-grid">
                    <?php if (empty($products)): ?>
                        <div class="empty-state">
                            <p>Tidak ada produk yang sesuai dengan filter</p>
                            <button onclick="window.location.href='?'" class="btn-primary">Lihat Semua Produk</button>
                        </div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="product-card <?= $product['stock'] == 0 ? 'out-of-stock' : '' ?>">
                                <?php if ($product['stock'] == 0): ?>
                                    <div class="stock-overlay">STOK HABIS</div>
                                <?php endif; ?>
                                
                                <a href="/product/<?= $product['product_id'] ?>" class="product-link">
                                    <div class="product-image">
                                        <img src="<?= htmlspecialchars($product['main_image_path']) ?>" 
                                             alt="<?= htmlspecialchars($product['product_name']) ?>"
                                             loading="lazy">
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><?= htmlspecialchars($product['product_name']) ?></h3>
                                        <p class="product-store">🏪 <?= htmlspecialchars($product['store_name']) ?></p>
                                        <div class="product-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></div>
                                        <div class="product-meta">
                                            <span>📦 Stok: <?= $product['stock'] ?></span>
                                        </div>
                                    </div>
                                </a>
                                
                                <?php if ($product['stock'] > 0): ?>
                                    <button class="btn-add-cart" data-product-id="<?= $product['product_id'] ?>">
                                        + Keranjang
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <div class="pagination">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <a href="?page=<?= $pagination['current_page'] - 1 ?><?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" class="pagination-btn">
                                ◀ Prev
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <a href="?page=<?= $i ?><?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" 
                               class="pagination-btn <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <a href="?page=<?= $pagination['current_page'] + 1 ?><?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" class="pagination-btn">
                                Next ▶
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<script>
function removeFilter(param) {
    const params = new URLSearchParams(window.location.search);
    params.delete(param);
    window.location.href = window.location.pathname + '?' + params.toString();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
