<?php
use App\Utils\Helpers;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title ?? 'Form Produk'); ?> - nimonspedia</title>
    <link href="/assets/libs/quill/quill.snow.css" rel="stylesheet">
    <link href="/assets/css/components/button.css" rel="stylesheet">
    <link href="/assets/css/components/toast.css" rel="stylesheet">
    <link href="/assets/css/components/confirmation-modal.css" rel="stylesheet">
    <link href="/assets/css/components/image-uploader.css" rel="stylesheet">
    <link href="/assets/css/pages/seller-product-form.css" rel="stylesheet">
    <style>
        .flash-message { padding: 10px; margin-bottom: 15px; }
        .error { background-color: #f8d7da; color: #721c24; }
        label { display: block; margin-top: 10px; }
    </style>
    <script>
        const product = <?php echo json_encode($product); ?>; 
    </script>
</head>
<?php $isEditMode = ($product !== null); ?>
<body>
    <?php require_once BASE_PATH . '/src/views/layouts/seller-navbar.php'; ?>
    
    <div class="header"></div>
    
    <div class="page-header">
        <div class="page-header-content">
            <div class="page-title-section">
                <button class="back-button" aria-label="Kembali ke halaman sebelumnya">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div>
                    <h1 class="page-title"><?php echo htmlspecialchars($page_title ?? 'Form Produk'); ?></h1>
                </div>
            </div>
            <div class="header-actions">
                <button class="btn cancel-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    Batal
                </button>
                <button class="btn submit-btn" form="product-form" id="submit-product-btn" disabled>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M22 2L11 13M22 2L15 22L11 13M22 2L2 9L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <?php echo $isEditMode ? 'Simpan Perubahan' : 'Kirim untuk ditinjau'; ?>
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-section">
                <div class="sidebar-section-title">
                    <img src="data:image/png;base64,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" 
                    weight = "30px" height = "30px" alt="Foto saran">
                    Saran
                </div>
                
                <div class="sidebar-section-desc">
                    Melengkapi informasi produk bisa membantu meningkatkan eksposur produk.
                </div>
            </div>
            
            <a href="#product-basic" class="sidebar-item active">Informasi dasar</a>
            <a href="#product-detail" class="sidebar-item">Detail produk</a>
            <a href="#product-price" class="sidebar-item">Info penjualan</a>
        </aside>

        <form class="form-container"
            id="product-form" 
            action="<?php echo $form_action; ?>" 
            method="POST" 
            enctype="multipart/form-data">
            <div class="form-content">
                <h2 id="product-basic">Informasi dasar</h2>

                <div class="form-group">
                    <label class="form-label">
                        <span class="required">*</span> Gambar
                        <span class="help-tooltip">?</span>
                    </label>
                    <p class="form-description">
                        Dimensi: 800 x 800 piksel. Ukuran maks. file: 2 MB. Format: JPG, JPEG, PNG.
                    </p>
                <?php
                $uploader_id = 'product-image-uploader';
                $input_name = 'product_image';
                $is_required = true;
                $is_edit_mode = ($product !== null);
                $initial_src = ($is_edit_mode && !empty($product['main_image_path'])) 
                                ? '/' . htmlspecialchars($product['main_image_path']) 
                                : '#';

                require BASE_PATH . '/src/views/layouts/image-uploader.php';
                ?>
                <div class="form-group">
                    <label class="form-label">
                        <span class="required">*</span> Nama produk
                        <span class="help-tooltip">?</span>
                    </label>
                    <input type="text" 
                        class="form-input" 
                        placeholder="Masukkan nama produk"
                        name="product_name"
                        id="product-name-input"
                        maxlength="200"
                        value="<?php echo htmlspecialchars($product['product_name'] ?? ''); ?>" required>
                    <div class="char-counter">0/200</div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span class="required">*</span> Kategori
                        <span class="help-tooltip">?</span>
                    </label>
                    <label for="selectCategory" class="visually-hidden">Pilih Kategori</label>
                    <select id = "selectCategory" name="category_id" class="form-input" required>
                        
                        <option value="" <?php echo ($product === null) ? 'selected' : ''; ?> disabled>
                            Pilih kategori
                        </option>

                        <?php foreach ($categories as $category): ?>
                            <option 
                                value="<?php echo $category['category_id']; ?>"
                                
                                <?php 
                                    if ($product !== null && isset($product['category_id']) && $product['category_id'] == $category['category_id']) {
                                        echo 'selected';
                                    }
                                ?>
                            >
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>
            </div>

            <div class = "form-content">
                <h2 id="product-detail">Detail produk</h2>
                    <label class="form-label">
                        <span class="required">*</span> Deskripsi
                        <span class="help-tooltip">?</span>
                    </label>
                <div class="quill-editor-component">
                    <div class="quill-editor-container" style="height: 200px;"></div>
                    <textarea name="description" class="quill-data-input" style="display:none;"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>
            </div>

            <div class = "form-content">
                <h2 id="product-price">Info penjualan</h2>
                <div class="form-row">
                    <div class="form-group form-group-half">
                        <label class="form-label">
                            <span class="required">*</span> Harga jual
                            <span class="help-tooltip">?</span>
                        </label>
                        <div class="input-with-prefix">
                            <span class="input-prefix">Rp</span>
                            <input type="number" class="form-input input-with-prefix-field" placeholder="0"
                            name = 'price'
                            value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-group form-group-half">
                        <label class="form-label">
                            <span class="required">*</span> Kuantitas
                            <span class="help-tooltip">?</span>
                        </label>
                        <input type="number" class="form-input" placeholder="0"
                            name = 'stock'
                            value="<?php echo htmlspecialchars($product['stock'] ?? ''); ?>" required>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/libs/quill/quill.min.js"></script>
    <script src="/assets/js/components/rich-text-editor.js"></script>
    <script src="/assets/js/components/confirmation-modal.js"></script>
    <script src="/assets/js/components/image-uploader.js"></script>
    <script src="/assets/js/pages/seller-product-form.js"></script>

    <?php Helpers::showToast()?>
    </body>
</html>