<?php
use App\Utils\Helpers;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi</title>
    <link href="/assets/css/components/toast.css" rel="stylesheet">
    <link href="/assets/css/components/navbar.css" rel="stylesheet">
    <link href="/assets/css/components/status-badge.css" rel="stylesheet">
    <link href="/assets/css/components/pagination2.css" rel="stylesheet">
    <link href="/assets/css/components/confirmation-modal.css" rel="stylesheet">
    <link href="/assets/css/pages/order-history.css" rel="stylesheet">
</head>
<body>
    <?php require BASE_PATH . '/src/views/layouts/navbar.php'; ?>

    <div class="container">
        <h1>Daftar Transaksi</h1>

        <div class="filter-section">
            <div class="search-row">
                <input type="text" class="search-input" placeholder="Cari transaksimu di sini" id="searchInput">
                
                <label for="categoryFilter" class="visually-hidden">Pilih Kategori Produk</label>
                <select class="dropdown" id="categoryFilter">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['category_id']; ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <input type="text" class="date-input" placeholder="Pilih Tanggal Transaksi" id="dateInput">
            </div>

            <div class="status-filters" id="status-filters">
                <span class="status-label">Status</span>
                <button class="filter-chip active" data-status="all">Semua</button>
                <button class="filter-chip" data-status="ongoing">Berlangsung</button>
                <button class="filter-chip" data-status="received">Berhasil</button> <button class="filter-chip" data-status="rejected">Tidak Berhasil</button> <button class="reset-filter" id="resetFilter">Reset Filter</button>
            </div>

            <div class="secondary-filters" id="secondary-filters">
                <button class="filter-chip" data-status="waiting_approval">Menunggu Konfirmasi</button>
                <button class="filter-chip" data-status="approved">Diproses</button>
                <button class="filter-chip" data-status="on_delivery">Dikirim</button>
                </div>
        </div>

        <div class="transaction-list" id="transaction-list-container">
            <?php 
                require BASE_PATH . '/src/views/buyer/order_list.php'; 
            ?>
        </div>

    </div>

    <div class="pagination" id="product-pagination-container">
        <span>Total rows: <?php echo $total?></span>
        <div class="per-page-wrapper">
            <label for="per-page-select" class="per-page-label">Item per Halaman:</label>
            <select id="per-page-select" class="per-page-select">
                <option value="4">4</option>
                <option value="8" selected>8</option>
                <option value="12">12</option>
                <option value="20">20</option></select>
        </div>
        <div class="pagination-controls">
            <button class="btn-page" <?php if (!$has_prev){echo 'disabled';}?>>‹</button>
            <?php for ($i = $start_page; $i <= $end_page; $i++):?>
                <button class="btn-page <?php if ($i == $current_page){echo 'active';}?>" value="<?php echo $i; ?>"><?php echo $i; ?></button>
            <?php endfor; ?>
            <button class="btn-page" <?php if (!$has_next){echo 'disabled';}?>>›</button>
        </div>
    </div>

    <script src="/assets/js/utils/ajax.js"></script>
    <script src="/assets/js/components/navbar.js"></script>
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/components/confirmation-modal.js"></script>
    <script src="/assets/js/components/pagination2.js"></script>
    <script src="/assets/js/pages/order-history.js"></script>
    <?php Helpers::showToast()?>
    
</body>
</html>