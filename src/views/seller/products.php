<?php
use App\Utils\Helpers;
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - nimonspedia</title>
    <link href="/assets/css/pages/seller-products.css" rel="stylesheet">
    <link href="/assets/css/components/toast.css" rel="stylesheet">
    <link href="/assets/css/components/button.css" rel="stylesheet">
    <link href="/assets/css/components/confirmation-modal.css" rel="stylesheet">
</head>
<body>
    <?php require_once BASE_PATH . '/src/views/layouts/seller-navbar.php'; ?>
    
    <div class="header">
        <div class="header-left">
            <h1>Kelola produk</h1>
            <a href="#" class="tutorial-link">Tutorial & Bantuan</a>
        </div>
        <div class="header-right">
            <button class="btn btn-add">Tambah produk</button>
        </div>
    </div>

    <div class="tabs-container">
        <div class="tabs">
            <div class="tab active">Ringkasan</div>
        </div>
    </div>

    <div class="content">

        <div class="product-tabs">
            <div class="product-tabs-header">
                <div id = activeProduct class="product-tab active">Aktif <span class="count"><? echo $total_row; ?></span></div>
                <!-- <div id = deleteProduct class="product-tab">Dihapus</div> -->
            </div>

            <div class="product-filters">
                <div class="search-box">
                    <input type="text" placeholder="Nama produk, ID, atau SKU" class="search-input">
                    <svg class="search-icon">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.0744 11.0174C9.10958 11.7789 7.89115 12.2334 6.56657 12.2334C3.43696 12.2334 0.899902 9.6963 0.899902 6.56669C0.899902 3.43708 3.43696 0.900024 6.56657 0.900024C9.69618 0.900024 12.2332 3.43708 12.2332 6.56669C12.2332 7.89127 11.7788 9.1097 11.0173 10.0746L14.8496 13.907C14.9798 14.0371 14.9798 14.2482 14.8496 14.3784L14.3782 14.8498C14.2481 14.9799 14.037 14.9799 13.9068 14.8498L10.0744 11.0174ZM10.8999 6.56669C10.8999 8.95992 8.9598 10.9 6.56657 10.9C4.17334 10.9 2.23324 8.95992 2.23324 6.56669C2.23324 4.17346 4.17334 2.23336 6.56657 2.23336C8.9598 2.23336 10.8999 4.17346 10.8999 6.56669Z" fill-opacity="1"></path>
                    </svg>
                </div>
                <div class="custom-dropdown-wrapper">
                    <button class="filter-dropdown status-dropdown" id="statusDropdown">
                        <span class="dropdown-label">Kategori: <strong id="selectedStatus">-</strong></span>
                    </button>
                    <div class="dropdown-menu" id="statusDropdownMenu">
                        <div class="dropdown-item category">
                            <?php foreach ($categories as $category): ?>
                            <input type="radio" name="status" id="status-<?php echo htmlspecialchars($category['name']); ?>" value="<?php echo htmlspecialchars($category['category_id']); ?>">
                            <label for="status-<?php echo $category['name']; ?>">
                                <span class="radio-icon"></span>

                                <?php echo htmlspecialchars($category['name']); ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="dropdown-footer">
                            <button class="clear-filters-btn">Clear filters</button>
                        </div>
                    </div>
                </div>

                <div class="custom-dropdown-wrapper">
                    <button class="filter-dropdown status-dropdown" id="sortingDropdown">
                        <span class="dropdown-label">Urutkan: <strong id="selectedSorting">Terbaru</strong></span>
                    </button>
                    <div class="dropdown-menu" id="sortingDropdownMenu">
                        <div class="dropdown-item sorting">
                            <input type="radio" name="sorting" id="sorting-created_at_desc" value="created_at_desc">
                            <label for="sorting-created_at_desc">
                                <span class="radio-icon"></span>
                                Terbaru
                            </label>

                            <input type="radio" name="sorting" id="sorting-created_at_asc" value="created_at_asc">
                            <label for="sorting-created_at_asc">
                                <span class="radio-icon"></span>
                                Terlama
                            </label>

                            <input type="radio" name="sorting" id="sorting-product_name_asc" value="product_name_asc">
                            <label for="sorting-product_name_asc">
                                <span class="radio-icon"></span>
                                Nama (A-Z)
                            </label>

                            <input type="radio" name="sorting" id="sorting-product_name_desc" value="product_name_desc">
                            <label for="sorting-product_name_desc">
                                <span class="radio-icon"></span>
                                Nama (Z-A)
                            </label>

                            <input type="radio" name="sorting" id="sorting-price_asc" value="price_asc">
                            <label for="sorting-price_asc">
                                <span class="radio-icon"></span>
                                Harga (Terendah)
                            </label>

                            <input type="radio" name="sorting" id="sorting-price_desc" value="price_desc">
                            <label for="sorting-price_desc">
                                <span class="radio-icon"></span>
                                Harga (Tertinggi)
                            </label>

                            <input type="radio" name="sorting" id="sorting-stock_asc" value="stock_asc">
                            <label for="sorting-stock_asc">
                                <span class="radio-icon"></span>
                                Stok (Tersedikit)
                            </label>

                            <input type="radio" name="sorting" id="sorting-stock_desc" value="stock_desc">
                            <label for="sorting-stock_desc">
                                <span class="radio-icon"></span>
                                Stok (Terbanyak)
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="product-table">
                <table>
                    <thead>

                        <tr>
                            <th width="40"><input type="checkbox" id="select-all"></th>
                            <th>Produk</th>
                            <th>Performa <span class="info-icon">?</span></th>
                            <th>Stok</th>
                            <th>Harga jual</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="product-table-body">
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="product-info">
                                    <img 
                                    src="/<?php echo htmlspecialchars($product['main_image_path']); ?>" alt="Product" class="product-img">
                                    <div>
                                        <div class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></div>
                                        <div class="product-id">ID:<?php echo htmlspecialchars($product['product_id']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">--</td>
                            <td class="text-center"><?php echo htmlspecialchars($product['stock']); ?></td>
                            <td class="price"><?php echo htmlspecialchars(Helpers::formatRupiah($product['price'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-edit" title="Edit" data-product-id="<?php echo $product['product_id'];?>">
                                        <svg width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12.3146 1.78116C12.0492 1.53346 11.6352 1.54059 11.3786 1.79729L6.51321 6.66279C6.38688 6.78913 6.3159 6.96048 6.3159 7.13916V9.0105C6.3159 9.38257 6.61751 9.68419 6.98957 9.68419H8.7361C8.91476 9.68419 9.08611 9.61321 9.21245 9.48687L14.2025 4.49662C14.3317 4.36743 14.4029 4.19131 14.3998 4.00864C14.3966 3.82597 14.3194 3.65241 14.1858 3.52775L12.3146 1.78116ZM7.66323 7.41821L11.871 3.21025L12.7568 4.03696L8.45706 8.33682H7.66323V7.41821ZM7.66282 1.59998C7.84884 1.59998 7.99965 1.75078 7.99965 1.93682V2.6105C7.99965 2.79653 7.84884 2.94734 7.66282 2.94734H3.62084C3.24879 2.94734 2.94718 3.24896 2.94718 3.62103V12.3789C2.94718 12.751 3.24879 13.0526 3.62084 13.0526H12.3785C12.7505 13.0526 13.0521 12.751 13.0521 12.3789V8.33682C13.0521 8.15078 13.2029 7.99998 13.3889 7.99998H14.0626C14.2486 7.99998 14.3994 8.15078 14.3994 8.33682V12.3789C14.3994 13.4951 13.4946 14.4 12.3785 14.4H3.62084C2.50468 14.4 1.59985 13.4951 1.59985 12.3789V3.62103C1.59985 2.50483 2.50468 1.59998 3.62084 1.59998H7.66282Z" fill-opacity="1"></path></svg>
                                    </button>
                                    <button class="btn-icon btn-delete" title="Hapus" data-product-id="<?php echo $product['product_id'];?>">
                                        <svg viewBox="0 0 16 16" width="1em" height="1em"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 4H4v9a1 1 0 001 1h6a1 1 0 001-1V4zM3 3v10a2 2 0 002 2h6a2 2 0 002-2V3H3z"></path><path d="M2 3.5a.5.5 0 01.5-.5h11a.5.5 0 010 1h-11a.5.5 0 01-.5-.5zm4-2a.5.5 0 01.5-.5h3a.5.5 0 010 1h-3a.5.5 0 01-.5-.5zm0 5a.5.5 0 011 0v4a.5.5 0 01-1 0v-4zm3 0a.5.5 0 011 0v4a.5.5 0 01-1 0v-4z"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                    <tbody class="loading-state">
                        <tr>
                            <td><div class="skeleton skeleton-checkbox"></div></td>
                            <td>
                                <div class="product-info">
                                    <div class="skeleton skeleton-image"></div>
                                    <div class="skeleton-text-wrapper">
                                        <div class="skeleton skeleton-text skeleton-title"></div>
                                        <div class="skeleton skeleton-text skeleton-subtitle"></div>
                                    </div>
                                </div>
                            </td>
                            <td><div class="skeleton skeleton-text skeleton-short"></div></td>
                            <td><div class="skeleton skeleton-badge-group">
                                <div class="skeleton skeleton-badge"></div>
                                <div class="skeleton skeleton-badge"></div>
                                <div class="skeleton skeleton-text skeleton-time"></div>
                            </div></td>
                            <td><div class="skeleton skeleton-text skeleton-short"></div></td>
                            <td><div class="skeleton skeleton-text skeleton-price"></div></td>
                            <td><div class="skeleton skeleton-actions">
                                <div class="skeleton skeleton-icon"></div>
                                <div class="skeleton skeleton-icon"></div>
                            </div></td>
                        </tr>
                        <tr>
                            <td><div class="skeleton skeleton-checkbox"></div></td>
                            <td>
                                <div class="product-info">
                                    <div class="skeleton skeleton-image"></div>
                                    <div class="skeleton-text-wrapper">
                                        <div class="skeleton skeleton-text skeleton-title"></div>
                                        <div class="skeleton skeleton-text skeleton-subtitle"></div>
                                    </div>
                                </div>
                            </td>
                            <td><div class="skeleton skeleton-text skeleton-short"></div></td>
                            <td><div class="skeleton skeleton-badge-group">
                                <div class="skeleton skeleton-badge"></div>
                                <div class="skeleton skeleton-badge"></div>
                                <div class="skeleton skeleton-text skeleton-time"></div>
                            </div></td>
                            <td><div class="skeleton skeleton-text skeleton-short"></div></td>
                            <td><div class="skeleton skeleton-text skeleton-price"></div></td>
                            <td><div class="skeleton skeleton-actions">
                                <div class="skeleton skeleton-icon"></div>
                                <div class="skeleton skeleton-icon"></div>
                            </div></td>
                        </tr>
                        <tr>
                            <td><div class="skeleton skeleton-checkbox"></div></td>
                            <td>
                                <div class="product-info">
                                    <div class="skeleton skeleton-image"></div>
                                    <div class="skeleton-text-wrapper">
                                        <div class="skeleton skeleton-text skeleton-title"></div>
                                        <div class="skeleton skeleton-text skeleton-subtitle"></div>
                                    </div>
                                </div>
                            </td>
                            <td><div class="skeleton skeleton-text skeleton-short"></div></td>
                            <td><div class="skeleton skeleton-badge-group">
                                <div class="skeleton skeleton-badge"></div>
                                <div class="skeleton skeleton-badge"></div>
                                <div class="skeleton skeleton-text skeleton-time"></div>
                            </div></td>
                            <td><div class="skeleton skeleton-text skeleton-short"></div></td>
                            <td><div class="skeleton skeleton-text skeleton-price"></div></td>
                            <td><div class="skeleton skeleton-actions">
                                <div class="skeleton skeleton-icon"></div>
                                <div class="skeleton skeleton-icon"></div>
                            </div></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <span>Total rows: <?php echo $total_row?></span>
                <div class="pagination-controls">
                    <button class="btn-page" <?php if (!$has_prev){echo 'disabled';}?>>‹</button>
                    <?php for ($i = $start_page; $i <= $end_page; $i++):?>
                    <button class="btn-page <?php if ($i == $current_page){echo 'active';}?>" style="font-size: 14px" value="<?php echo $i; ?>"><?php echo $i; ?></button>
                    <?php endfor; ?>
                    <button class="btn-page" <?php if (!$has_next){echo 'disabled';}?>>›</button>
                </div>
            </div>

            <div class="empty-state" <?= !empty($products) ? 'style="display:none"' : '' ?>>
                <div class="empty-icon">📦</div>
                <h3>Belum ada produk</h3>
                <p>Mulai dengan menambahkan produk atau lihat opsi daftar produk lainnya.</p>
                <div class="empty-actions">
                    <button class="btn btn-add">Tambah produk</button>
                </div>
            </div>
        </div>
    </div>


    <script src="/assets/js/utils/ajax.js"></script>
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/components/confirmation-modal.js"></script>
    <script src="/assets/js/pages/seller-products.js"></script>
    <?php Helpers::showToast()?>


</body>
</html>