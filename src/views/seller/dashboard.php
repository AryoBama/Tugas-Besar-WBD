<?php use App\Utils\Helpers;?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Seller - nimonspedia</title>
    <link href="/assets/libs/quill/quill.snow.css" rel="stylesheet">
    <link href="/assets/css/pages/seller-dashboard.css" rel="stylesheet"></link>
    <link href="/assets/css/components/toast.css" rel="stylesheet">
    <style>
        /* Css buat notif */
        .flash-message { padding: 10px; margin-bottom: 15px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>
    <?php require_once BASE_PATH . '/src/views/layouts/seller-navbar.php'; ?>

    <div class="container">
        <div class="header-info">
            <div class="store-profile-section">
                <div class="store-avatar-wrapper">
                    <div class="store-avatar" id="storeAvatarDisplay">
                        <img src="/<?php echo  !empty($store['store_logo_path']) ? $store['store_logo_path'] : ''; ?>" 
                             alt="Store Logo" 
                             id="storeLogoImg"
                             onerror="this.parentElement.innerHTML='<span class=\'avatar-placeholder\'><?php echo strtoupper(substr($store['store_name'], 0, 1)); ?></span>'">
                    </div>
                    <div class="avatar-badge">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M10 0L12.2451 6.90983L19.5106 6.90983L13.6327 11.1803L15.8779 18.0902L10 13.8197L4.12215 18.0902L6.36729 11.1803L0.489435 6.90983L7.75486 6.90983L10 0Z" fill="#FFB800"/>
                        </svg>
                    </div>
                </div>
                <div class="store-info-main">
                    <h1 class="store-name" id="storeName"><?php echo $store['store_name']; ?></h1>
                    <p class="store-tagline">Bergabung sejak <?php echo $store['created_at']; ?></p>
                    <div class="store-meta">
                        <span class="meta-item">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                <path d="M8 0C5.24 0 3 2.24 3 5c0 3.75 5 11 5 11s5-7.25 5-11c0-2.76-2.24-5-5-5zm0 7c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
                            </svg>
                            <?php echo $user['address']; ?>
                        </span>
                        <span class="meta-item">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2zm13 2.383l-4.758 2.855L15 11.114v-5.73zm-.034 6.878L9.271 8.82 8 9.583 6.728 8.82l-5.694 3.44A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.739zM1 11.114l4.758-2.876L1 5.383v5.73z"/>
                            </svg>
                            <?php echo $user['email']; ?>
                        </span>
                    </div>
                </div>
                <button class="edit-btn">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="currentColor">
                        <path d="M12.5 0l1.768 1.768-9.5 9.5H3v-1.768l9.5-9.5zM15 2.268L13.232 0.5l1.5-1.5L16.5 0.768 15 2.268z"/>
                    </svg>
                    Edit Profil Toko
                </button>
            </div>
            
            <div class="store-description-card">
                <h3 class="description-title">Tentang Toko</h3>
                <div class="description-content" id="displayDescription">
                    <?php echo $store['store_description']; ?>
                </div>
            </div>
        </div>

        <div class="stats-section">
            <h2 class="section-title">Ringkasan Toko</h2>
            <div class="stats-grid">
                <div class="stat-card products">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 7h-4V4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v3H4c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zM10 4h4v3h-4V4zm10 16H4V9h16v11z"/>
                            </svg>
                        </div>
                        <div class="stat-trend up">
                            <span>+12%</span>
                        </div>
                    </div>
                    <div class="stat-label">Total Produk</div>
                    <div class="stat-value" id="totalProducts"><?php echo $stats['total_products']; ?></div>
                    <div class="stat-footer">Produk aktif</div>
                </div>
                
                <div class="stat-card orders">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
                            </svg>
                        </div>
                        <div class="stat-trend pending">
                            <span>!</span>
                        </div>
                    </div>
                    <div class="stat-label">Pending Orders</div>
                    <div class="stat-value" id="pendingOrders"><?php echo $stats['pending_orders']; ?></div>
                    <div class="stat-footer">Menunggu diproses</div>
                </div>
                
                <div class="stat-card stock">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                            </svg>
                        </div>
                        <div class="stat-trend warning">
                            <span>⚠️</span>
                        </div>
                    </div>
                    <div class="stat-label">Stok Menipis</div>
                    <div class="stat-value" id="lowStock"><?php echo $stats['low_stock']; ?></div>
                    <div class="stat-footer">Perlu restock segera</div>
                </div>
                
                <div class="stat-card revenue">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                            </svg>
                        </div>
                        <div class="stat-trend up">
                            <span>+28%</span>
                        </div>
                    </div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value currency" id="totalRevenue"><?php echo $stats['total_revenue']; ?></div>
                    <div class="stat-footer">Bulan ini</div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Profil Toko</h2>
                <button class="close-modal">×</button>
            </div>
            <form id="editForm" action="/seller/store" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="inputStoreLogo">Logo Toko</label>
                    <div class="logo-upload-wrapper">
                        <div class="logo-preview" id="logoPreview">
                            <img src="/<?php echo !empty($store['store_logo_path']) ? $store['store_logo_path'] : ''; ?>" 
                                 alt="Preview" 
                                 id="logoPreviewImg"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="logo-placeholder" style="<?php echo "/" . !empty($store['store_logo_path']) ? 'display:none;' : ''; ?>">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="currentColor" opacity="0.3">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                                <span>Logo Toko</span>
                            </div>
                        </div>
                        <div class="logo-upload-actions">
                            <input type="file" id="inputStoreLogo" name="store_image" accept="image/*" style="display: none;">
                            <button type="button" class="btn btn-upload" onclick="document.getElementById('inputStoreLogo').click()">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19 7v2.99s-1.99.01-2 0V7h-3s.01-1.99 0-2h3V2h2v3h3v2h-3zm-3 4V8h-3V5H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8h-3zM5 19l3-4 2 3 3-4 4 5H5z"/>
                                </svg>
                                Pilih Foto
                            </button>
                            <p class="upload-hint">Format: JPG, PNG. Max 2MB</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="inputStoreName">Nama Toko</label>
                    <input type="text" id="inputStoreName" name="store_name" placeholder="Masukkan nama toko" required>
                </div>

                <div class="form-group">
                    <label for="inputStoreDescription">Deskripsi Toko</label>
                    <div class="quill-editor-component">
                        <div class="quill-editor-container" style="height: 150px;"></div>
                        <textarea name="store_description" id= "inputStoreDescription" class="quill-data-input" style="display:none;"><?php echo htmlspecialchars($store['store_description'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <!-- <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button> -->
                    <button type="submit" class="btn btn-primary">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="/assets/js/utils/ajax.js"></script>
    <script src="/assets/libs/quill/quill.min.js"></script>
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/components/rich-text-editor.js"></script>
    <script src="/assets/js/pages/seller-dashboard.js"></script>

    <?php Helpers::showToast()?>
</body>
</html>