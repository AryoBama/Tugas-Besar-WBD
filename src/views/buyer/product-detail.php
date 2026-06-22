<?php
error_reporting(E_ERROR | E_PARSE);

$pageTitle = $product['product_name'] ?? 'Detail Produk';

// ✅ PASTIKAN CSS TER-LOAD DENGAN BENAR
$pageCSS = [
    '/assets/css/pages/product-detail.css?v=' . time() // Add cache buster
];

require_once BASE_PATH . '/src/views/layouts/header.php';
require_once BASE_PATH . '/src/views/layouts/navbar.php';

$isLoggedIn = isset($_SESSION['user_id']);
$isBuyer = $isLoggedIn && ($_SESSION['role'] ?? '') === 'BUYER';
?>

<!-- ✅ TAMBAHKAN INLINE CRITICAL CSS UNTUK FALLBACK -->
<style>
/* Critical CSS untuk memastikan layout tidak hancur */
.product-detail-page {
    background: #f5f5f5;
    min-height: 100vh;
    padding: 20px 0;
}
.pd-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
.pd-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    background: white;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 40px;
}
@media (max-width: 968px) {
    .pd-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="product-detail-page">
    <div class="pd-container">
        <!-- Breadcrumb -->
        <nav class="pd-breadcrumb" style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 14px;">
            <a href="/" style="color: #4b5563; text-decoration: none;">Beranda</a>
            <span style="color: #999;">/</span>
            <?php if (!empty($categories) && isset($categories[0])): ?>
                <a href="/?category=<?= $categories[0]['category_id'] ?>" style="color: #4b5563; text-decoration: none;">
                    <?= htmlspecialchars($categories[0]['name']) ?>
                </a>
                <span style="color: #999;">/</span>
            <?php endif; ?>
            <span style="color: #1f2937; font-weight: 500;"><?= htmlspecialchars($product['product_name']) ?></span>
        </nav>

        <!-- Main Grid -->
        <div class="pd-grid">
            <!-- LEFT COLUMN: Images -->
            <div class="pd-images" style="position: static; top: 100px; height: fit-content;">
                <!-- Main Image -->
                <div class="pd-main-image" style="position: relative; width: 100%; aspect-ratio: 1; background: #fafafa; border-radius: 12px; overflow: hidden; border: 1px solid #e0e0e0; margin-bottom: 16px;">
                    <?php if ($product['out_of_stock']): ?>
                        <div style="position: absolute; top: 16px; left: 16px; padding: 8px 16px; background: rgba(220, 53, 69, 0.95); color: white; border-radius: 6px; font-size: 13px; font-weight: 600; z-index: 10;">
                            STOK HABIS
                        </div>
                    <?php endif; ?>
                    
                    <img 
                        id="mainProductImage"
                        src="/<?= htmlspecialchars($product['main_image_path'] ) ?>" 
                        alt="<?= htmlspecialchars($product['product_name']) ?>"
                        style="width: 100%; height: 100%; object-fit: contain; display: block;"
                    >
                </div>

                <!-- Thumbnails -->
                <?php if (!empty($images) && count($images) > 1): ?>
                    <div class="pd-thumbnails" style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <?php foreach ($images as $idx => $img): ?>
                            <div class="pd-thumb <?= $idx === 0 ? 'active' : '' ?>" 
                                 onclick="switchImage('<?= htmlspecialchars($img['image_path']) ?>', this)"
                                 style="width: 80px; height: 80px; border: 2px solid <?= $idx === 0 ? '#00aa5b' : '#e0e0e0' ?>; border-radius: 8px; overflow: hidden; cursor: pointer; transition: all 0.2s;">
                                <img src="/<?= htmlspecialchars($img['image_path']) ?>" 
                                     alt="Gambar <?= $idx + 1 ?>"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- RIGHT COLUMN: Product Info -->
            <div class="pd-info">
                <!-- Product Name -->
                <h1 style="font-size: 24px; font-weight: 700; color: #1a1a1a; line-height: 1.4; margin: 0 0 16px 0;">
                    <?= htmlspecialchars($product['product_name']) ?>
                </h1>

                <!-- Meta: Rating & Sold -->
                <div style="display: flex; align-items: center; gap: 12px; padding-bottom: 16px; margin-bottom: 16px; border-bottom: 1px solid #e0e0e0; font-size: 14px;">
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <span style="color: #92400e; font-weight: 600;">⭐ 4.8</span>
                        <span style="color: #4b5563;">(120 ulasan)</span>
                    </div>
                    <span style="color: #ccc;">•</span>
                    <span style="color: #4b5563;">Terjual 500+</span>
                </div>

                <!-- Price -->
                <div style="font-size: 32px; font-weight: 700; color: #d32f2f; margin-bottom: 20px;">
                    <?= $product['price_formatted'] ?>
                </div>

                <!-- Stock Status -->
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: #f5f5f5; border-radius: 8px; margin-bottom: 20px;">
                    <span style="font-weight: 600; color: #666;">Status Stok:</span>
                    <span style="font-weight: 600; color: <?= $product['out_of_stock'] ? '#d32f2f' : '#2e7d32' ?>;">
                        <?php if ($product['out_of_stock']): ?>
                            Stok Habis
                        <?php else: ?>
                            Tersedia (<?= $product['stock'] ?> unit)
                        <?php endif; ?>
                    </span>
                </div>

                <!-- Categories -->
                <?php if (!empty($categories)): ?>
                    <div style="margin-bottom: 20px;">
                        <span style="font-weight: 600; color: #666; display: block; margin-bottom: 8px;">Kategori:</span>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <?php foreach ($categories as $cat): ?>
                                <a href="/?category=<?= $cat['category_id'] ?>" 
                                   style="padding: 6px 14px; background: #e8f5e9; color: #2e7d32; border-radius: 16px; font-size: 13px; font-weight: 500; text-decoration: none; transition: all 0.2s;"
                                   onmouseover="this.style.background='#2e7d32'; this.style.color='white';"
                                   onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Description -->
                <div style="padding: 20px; background: #f9f9f9; border-radius: 8px; margin-bottom: 20px;">
                    <h2 style="font-size: 16px; font-weight: 600; margin: 0 0 12px 0; color: #333;">Detail Produk</h2>
                    <div style="font-size: 14px; line-height: 1.7; color: #555;">
                        <?php
                        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h1><h2><h3><h4><h5><h6>';
                        $cleanDescription = ($product['description'] ?? 'Tidak ada deskripsi produk.');
                        echo $cleanDescription;
                        ?>
                    </div>
                </div>

                <!-- Store Card -->
                <?php if ($store): ?>
                    <div style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 20px; background: #fafafa; margin-bottom: 20px;">
                        <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #00aa5b, #007a3d); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 28px; flex-shrink: 0;">
                                🏪
                            </div>
                            <div style="flex: 1;">
                                <h2 style="font-size: 18px; font-weight: 700; margin: 0 0 6px 0; color: #1a1a1a;">
                                    <?= htmlspecialchars($store['store_name'] ?? 'Toko Tidak Dikenal') ?>
                                </h2>
                                <?php if (!empty($store['store_description'])): ?>
                                    <p style="font-size: 13px; color: #666; margin: 0 0 8px 0; line-height: 1.5;">
                                        <?=(mb_substr($store['store_description'], 0, 100)) ?>
                                        <?= mb_strlen($store['store_description']) > 100 ? '...' : '' ?>
                                    </p>
                                <?php endif; ?>
                                <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #666;">
                                    <span>⭐ 4.9</span>
                                    <span>•</span>
                                    <span>Online</span>
                                </div>
                            </div>
                        </div>
                        <a href="/store/<?= $store['store_id'] ?>" 
                           style="display: block; width: 100%; padding: 12px; background: white; color: #00aa5b; border: 2px solid #00aa5b; border-radius: 8px; font-weight: 600; text-align: center; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.background='#00aa5b'; this.style.color='white';"
                           onmouseout="this.style.background='white'; this.style.color='#00aa5b';">
                            Kunjungi Toko
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Add to Cart Section -->
                <div style="padding-top: 20px; border-top: 2px solid #e0e0e0;">
                    <?php if ($isLoggedIn && $isBuyer): ?>
                        <!-- Logged in Buyer -->
                        <?php if (!$product['out_of_stock']): ?>
                            <!-- Quantity -->
                            <div style="margin-bottom: 16px;">
                                <label for="productQuantity" style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Jumlah:</label>
                                <div style="display: inline-flex; align-items: center; border: 2px solid #e0e0e0; border-radius: 8px; overflow: hidden;">
                                    <button type="button" 
                                            onclick="decreaseQty()" 
                                            style="width: 44px; height: 44px; background: white; border: none; font-size: 20px; font-weight: 600; cursor: pointer;">
                                        −
                                    </button>
                                    <input type="number" 
                                           id="productQuantity" 
                                           value="1" 
                                           min="1" 
                                           max="<?= $product['stock'] ?>" 
                                           readonly
                                           style="width: 60px; height: 44px; border: none; border-left: 1px solid #e0e0e0; border-right: 1px solid #e0e0e0; text-align: center; font-size: 16px; font-weight: 600;">
                                    <button type="button" 
                                            onclick="increaseQty()" 
                                            style="width: 44px; height: 44px; background: white; border: none; font-size: 20px; font-weight: 600; cursor: pointer;">
                                        +
                                    </button>
                                </div>
                                <span style="display: block; margin-top: 6px; font-size: 12px; color: #999;">Max: <?= $product['stock'] ?> unit</span>
                            </div>

                            <!-- Add to Cart Button -->
                            <button type="button" 
                                    id="btnAddToCart"
                                    onclick="addProductToCart(<?= $product['product_id'] ?>)"
                                    style="display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 14px 24px; background: linear-gradient(135deg, #00aa5b, #007a3d); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,170,91,0.3)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                <span style="font-size: 20px;">🛒</span>
                                <span>Tambah ke Keranjang</span>
                            </button>
                        <?php else: ?>
                            <!-- Stock Habis -->
                            <button type="button" 
                                    disabled
                                    style="width: 100%; padding: 14px 24px; background: #e0e0e0; color: #999; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: not-allowed;">
                                Stok Habis
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Guest User -->
                        <div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 12px; padding: 20px; text-align: center;">
                            <p style="display: flex; align-items: center; justify-content: center; gap: 8px; margin: 0 0 16px 0; font-size: 15px; font-weight: 500; color: #856404;">
                                <span style="font-size: 20px;">ℹ️</span>
                                <span>Login untuk menambahkan ke keranjang</span>
                            </p>
                            <a href="/login?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" 
                               style="display: block; width: 100%; padding: 14px 24px; background: white; color: #00aa5b; border: 2px solid #00aa5b; border-radius: 8px; font-size: 16px; font-weight: 600; text-align: center; text-decoration: none; transition: all 0.2s;"
                               onmouseover="this.style.background='#00aa5b'; this.style.color='white';"
                               onmouseout="this.style.background='white'; this.style.color='#00aa5b';">
                                Login Sekarang
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
            <div style="margin-top: 40px;">
                <h2 style="font-size: 22px; font-weight: 700; margin: 0 0 20px 0; color: #1a1a1a;">Produk Serupa</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
                    <?php foreach (array_slice($relatedProducts, 0, 6) as $relProd): ?>
                        <a href="/product/<?= $relProd['product_id'] ?>" 
                           style="background: white; border-radius: 12px; overflow: hidden; border: 1px solid #e0e0e0; transition: all 0.2s; text-decoration: none; color: inherit;"
                           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 16px rgba(0,0,0,0.1)'; this.style.borderColor='#00aa5b';"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'; this.style.borderColor='#e0e0e0';">
                            <div style="position: relative; width: 100%; aspect-ratio: 1; background: #f5f5f5; overflow: hidden;">
                                <img src="/<?= htmlspecialchars($relProd['main_image_path'] );?>" 
                                     alt="<?= htmlspecialchars($relProd['product_name']) ?>"
                                     loading="lazy"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                                <?php if (($relProd['stock'] ?? 0) == 0): ?>
                                    <div style="position: absolute; top: 8px; left: 8px; padding: 4px 8px; background: rgba(220, 53, 69, 0.9); color: white; font-size: 11px; font-weight: 600; border-radius: 4px;">
                                        Habis
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div style="padding: 14px;">
                                <h3 style="font-size: 14px; font-weight: 600; margin: 0 0 8px 0; color: #333; overflow: hidden; text-overflow: ellipsis; display: -webkit-box;  -webkit-box-orient: vertical;">
                                    <?= htmlspecialchars($relProd['product_name'])?>
                                </h3>
                                <p style="font-size: 16px; font-weight: 700; color: #d32f2f; margin: 0 0 6px 0;">
                                    <?= $relProd['price_formatted'] ?>
                                </p>
                                <p style="font-size: 12px; color: #666; margin: 0;">
                                    🏪 <?= htmlspecialchars($relProd['store_name'] ?? 'Toko') ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Toast Container -->
<div id="toastContainer" style="position: fixed; top: 100px; right: 20px; z-index: 10000; display: flex; flex-direction: column; gap: 12px;"></div>

<!-- Loading Overlay -->
<div id="loadingOverlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; flex-direction: column; gap: 16px;">
    <div style="width: 50px; height: 50px; border: 4px solid rgba(255,255,255,0.3); border-top-color: white; border-radius: 50%; animation: spin 0.8s linear infinite;"></div>
    <p style="color: white; font-size: 16px; font-weight: 600;">Memproses...</p>
</div>

<style>
@keyframes spin {
    to { transform: rotate(360deg); }
}
@media (max-width: 968px) {
    .pd-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script src="/assets/js/pages/product-detail.js"></script>
<script src="/assets/js/utils/ajax.js"></script>
<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>