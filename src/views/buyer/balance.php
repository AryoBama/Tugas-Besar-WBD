<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
    header('Location: /login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Saldo - Nimonspedia</title>
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/components/navbar.css">
    <link rel="stylesheet" href="/assets/css/components/toast.css">
    <link rel="stylesheet" href="/assets/css/components/loading-overlay.css">
    <link rel="stylesheet" href="/assets/css/pages/balance.css">
</head>
<body>
    <?php require BASE_PATH . '/src/views/layouts/navbar.php'; ?>

    <div class="balance-container">
        <h1 class="page-title">Detail Saldo</h1>

        <div class="balance-content">
            <!-- Left Column - Balance Info -->
            <div class="balance-left">
                <!-- Total Saldo Card -->
                <div class="saldo-card">
                    <div class="saldo-header">
                        <div class="saldo-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="2" y="6" width="20" height="14" rx="2" stroke="#03ac0e" stroke-width="2"/>
                                <path d="M6 6V4C6 2.89543 6.89543 2 8 2H16C17.1046 2 18 2.89543 18 4V6" stroke="#03ac0e" stroke-width="2"/>
                            </svg>
                        </div>
                        <div class="saldo-info">
                            <div class="saldo-label">Total Saldo Aktif</div>
                            <div class="saldo-amount">Rp<?php echo number_format($user['balance'] ?? 0, 0, ',', '.'); ?></div>
                        </div>
                    </div>
                    <button class="btn-tarik-saldo">Tarik Saldo</button>
                </div>

                <!-- Saldo Breakdown -->
                <div class="saldo-breakdown">
                    <div class="breakdown-item">
                        <div class="breakdown-label">
                            Saldo Refund
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#9e9e9e">
                                <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                <path d="M12 16v-4M12 8h.01" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="breakdown-amount">Rp<?php echo number_format($refundBalance ?? 0, 0, ',', '.'); ?></div>
                    </div>
                    <div class="breakdown-item">
                        <div class="breakdown-label">
                            Saldo Penghasilan
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#9e9e9e">
                                <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                <path d="M12 16v-4M12 8h.01" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="breakdown-amount">Rp<?php echo number_format($earningBalance ?? 0, 0, ',', '.'); ?></div>
                    </div>
                </div>

                <!-- Link -->
                <div class="saldo-link">
                    Lihat penjelasan saldo <a href="#">di sini</a>
                </div>

                <!-- Layanan Finansial -->
                <div class="finansial-card">
                    <div class="finansial-title">Layanan Finansial</div>
                </div>
            </div>

            <!-- Right Column - Transaction History -->
            <div class="balance-right">
                <!-- Header with Date Range and Download -->
                <div class="history-header">
                    <h2 class="history-title">Riwayat Saldo</h2>
                    <div class="history-controls">
                        <div class="date-range-selector">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke-width="2"/>
                                <line x1="16" y1="2" x2="16" y2="6" stroke-width="2"/>
                                <line x1="8" y1="2" x2="8" y2="6" stroke-width="2"/>
                                <line x1="3" y1="10" x2="21" y2="10" stroke-width="2"/>
                            </svg>
                            <span>26 Okt 2025 - 2 Nov 2025</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <polyline points="6 9 12 15 18 9" stroke-width="2"/>
                            </svg>
                        </div>
                        <button class="btn-download">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke-width="2"/>
                                <polyline points="7 10 12 15 17 10" stroke-width="2"/>
                                <line x1="12" y1="15" x2="12" y2="3" stroke-width="2"/>
                            </svg>
                            Download Riwayat
                        </button>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="history-tabs">
                    <button class="tab-btn active">Semua Transaksi</button>
                    <button class="tab-btn">Penjualan</button>
                </div>

                <!-- Filter Buttons -->
                <div class="filter-buttons">
                    <button class="filter-btn active">Semua</button>
                    <button class="filter-btn">Saldo Refund</button>
                    <button class="filter-btn">Saldo Penghasilan</button>
                </div>

                <!-- Empty State -->
                <?php if (empty($transactions)): ?>
                    <div class="empty-state">
                        <p class="empty-text">Tidak ada transaksi pada rentang waktu ini</p>
                    </div>
                <?php else: ?>
                    <!-- Transaction list will be here -->
                    <div class="transaction-list">
                        <!-- Placeholder for transactions -->
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top-Up Modal -->
    <div class="topup-modal" id="topup-modal">
        <div class="topup-content">
            <div class="topup-header">
                <h2>💰 Top-Up Balance</h2>
                <button class="modal-close-btn" id="modal-close-btn">✕</button>
            </div>
            <form class="topup-form" id="topup-form">
                <div class="form-group">
                    <label for="amount-input">Amount</label>
                    <input 
                        type="number" 
                        id="amount-input" 
                        name="amount" 
                        placeholder="200000"
                        min="10000"
                        step="1000"
                        required
                    >
                </div>
                
                <div class="quick-amounts">
                    <button type="button" class="quick-amount-btn" data-amount="50000">50K</button>
                    <button type="button" class="quick-amount-btn" data-amount="100000">100K</button>
                    <button type="button" class="quick-amount-btn" data-amount="200000">200K</button>
                    <button type="button" class="quick-amount-btn" data-amount="500000">500K</button>
                    <button type="button" class="quick-amount-btn" data-amount="1000000">1M</button>
                    <button type="button" class="quick-amount-btn" data-amount="2000000">2M</button>
                </div>

                <button type="submit" class="submit-topup">Confirm Top-Up</button>
            </form>
        </div>
    </div>

    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/components/loading-overlay.js"></script>
    <script src="/assets/js/components/navbar.js"></script>
    <script src="/assets/js/pages/balance.js"></script>
</body>
</html>