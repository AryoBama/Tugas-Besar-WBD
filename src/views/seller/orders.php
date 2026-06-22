<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - nimonspedia</title>
    <link href="/assets/css/components/toast.css" rel="stylesheet">
    <link href="/assets/css/components/status-badge.css" rel="stylesheet">
    <link href="/assets/css/components/pagination2.css" rel="stylesheet">
    <link href="/assets/css/pages/seller-orders.css" rel="stylesheet">
</head>
<body>
    <?php require_once BASE_PATH . '/src/views/layouts/seller-navbar.php'; ?>
    
    <div class="header"> ... </div>

    <div class="container">
        <h1 class="page-title">Kelola Pesanan</h1>

        <div class="card">
            <div class="search-bar">
                <div class="search-input-wrapper">
                    <input type="text" class="search-input" id="searchInput" placeholder="Cari berdasarkan Order ID atau Nama Buyer...">
                    <span class="search-icon">🔍</span>
                </div>
            </div>

            <div class="tabs" id="orderTabs">
                <button class="tab active" data-status="waiting_approval">
                    Menunggu Konfirmasi
                    <span class="tab-badge"><?php

use App\Utils\Helpers;

 echo $counts['waiting_approval'] ?? 0; ?></span>
                </button>
                <button class="tab" data-status="approved">
                    Disetujui
                    <span class="tab-badge"><?php echo $counts['approved'] ?? 0; ?></span>
                </button>
                <button class="tab" data-status="on_delivery">
                    Dalam Pengiriman
                    <span class="tab-badge"><?php echo $counts['on_delivery'] ?? 0; ?></span>
                </button>
                <button class="tab" data-status="received">
                    Selesai
                    <span class="tab-badge"><?php echo $counts['received'] ?? 0; ?></span>
                </button>
                <button class="tab" data-status="rejected">
                    Ditolak
                    <span class="tab-badge"><?php echo $counts['rejected'] ?? 0; ?></span>
                </button>
            </div>

            <div class="table-container" id="tableContainer">
                <?php 
                    // Render tabel awal (halaman 1)
                    require BASE_PATH . '/src/views/seller/partials/order_table.php'; 
                ?>
            </div>

        </div>
    </div>
    

    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Detail Pesanan</h3>
                <button class="modal-close btn-close-modal">✕</button>
            </div>
            <div class="modal-body" id="detailContent"></div>
        </div>
    </div>

    <div class="modal" id="rejectModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tolak Pesanan</h3>
                <button class="modal-close btn-close-modal">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Alasan Penolakan *</label>
                    <textarea class="form-textarea" id="rejectReason" placeholder="Masukkan alasan penolakan pesanan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline btn-close-modal">Batal</button>
                <button class="btn btn-danger" id="confirmRejectBtn">Tolak Pesanan</button>
            </div>
        </div>
    </div>

    <div class="modal" id="deliveryModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Kirim Barang</h3>
                <button class="modal-close btn-close-modal">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Estimasi Waktu Pengiriman *</label>
                    <input type="date" class="form-input" id="deliveryTime">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline btn-close-modal">Batal</button>
                <button class="btn btn-primary" id="confirmDeliveryBtn">Kirim Barang</button>
            </div>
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
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/components/pagination2.js"></script>
    <script src="/assets/js/pages/seller-orders.js"></script>

    <?php Helpers::showToast()?>
</body>
</html>