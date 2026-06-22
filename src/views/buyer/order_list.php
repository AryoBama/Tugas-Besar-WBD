<?php
use App\Utils\Helpers;

if (empty($orders)): ?>
    <div class="empty-state">
        <svg class="empty-icon" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="30" width="80" height="70" rx="4" stroke="#CCCCCC" stroke-width="3" fill="none"/>
            <path d="M30 50 L50 70 L90 40" stroke="#CCCCCC" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="75" cy="25" r="8" fill="#CCCCCC"/>
            <line x1="79" y1="29" x2="95" y2="45" stroke="#CCCCCC" stroke-width="3" stroke-linecap="round"/>
        </svg>
        <div class="empty-title">Oops, nggak ada transaksi<br>yang sesuai filter</div>
        <div class="empty-subtitle">Coba reset atau ubah filter kamu, ya.</div>
        <!-- <button class = 'reset-filter' id="resetButton">Reset Filter</button> -->
    </div>
<?php endif; ?>

<?php foreach ($orders as $order): ?>
    <div class="transaction-card">
        <div class="transaction-header">
            <div class="transaction-status">
                <span class="store-name"><?php echo htmlspecialchars($order['store_name']); ?></span>
                
                <span class="transaction-date">
                    <?php echo \App\Utils\Helpers::formatDate($order['created_at']); ?>
                </span>
                
                <span class="status-badge <?php echo htmlspecialchars($order['status']); // 'success', 'cancelled', 'on_delivery' ?>">
                    <?php echo Helpers::renderStatusBadge($order['status']); ?>
                </span>
                
                <span class="transaction-id"><?php echo htmlspecialchars($order['order_id']); // atau ID invoice ?></span>
            </div>
        </div>
        <?php if (isset($order['items'])) {$item = $order['items'][0];}?>
        <div class="product-info">
            <img src="/<?php echo htmlspecialchars($item['main_image_path']); ?>" alt="Product" class="product-image">
            <div class="product-details">
                <div class="product-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                <div class="product-quantity">
                    <?php echo $item['quantity']; ?> barang x <?php echo Helpers::formatRupiah($item['price_at_order']); ?>
                </div>
                <div class="product-quantity">
                    <?php if (count($order['items']) > 1): ?>
                        (+<?php echo count($order['items']) - 1; ?> produk lain)
                    <?php endif; ?>
                </div>
            </div>
            <div class="product-price">
                <div class="price-label">Total Belanja</div>
                <div>Rp <?php echo number_format($order['total_price']); ?></div>
            </div>
        </div>

        <div class="transaction-footer">
            <button class="btn btn-outline" onclick="showModal('modal-<?php echo $order['order_id']; ?>')">Lihat Detail Transaksi</button>
            
            <?php if ($order['status'] === 'on_delivery'): ?>
                <button 
                    class="btn btn-primary btn-confirm-received" 
                    data-order-id="<?php echo $order['order_id']; ?>">
                    Konfirmasi Pesanan
                </button>
            <?php endif; ?>

            <button class="btn-menu">⋮</button>
        </div>
    </div>

    <div class="modal" id="modal-<?php echo $order['order_id']; ?>">
        <div class="modal-content">
            <div class="modal-header">
                Detail Transaksi
                <button onclick="closeModal('modal-<?php echo $order['order_id']; ?>')" style="float: right; background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <div class="detail-section">
                    <div class="section-title">
                        <?php 
                            $status_messages = [
                                'approved' => "Diproses",
                                'rejected' => "Dibatalkan sistem",
                                'waiting_approval' => "Diproses",
                                'on_delivery' => "Sedang dikirim",
                                'received' => "Pesanan selesai"
                            ];

                            echo $status_messages[$order['status']];
                        ?>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">No. Pesanan</span>
                        <span class="detail-value green">INV/20240820/MPL/4099931418</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Tanggal Pembelian</span>
                        <span class="detail-value"><?php echo Helpers::formatDate($order['created_at']) . ", " . Helpers::toIndonesianTime($order['created_at']); ?></span>
                    </div>
                </div>

                <div class="detail-section">
                    <div class="section-title">Detail Produk 
                        <span style="float: right; color: #03ac0e; cursor: pointer;">
                            <svg style="width: 16px; height: 16px; display: inline;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M16 12H8"></path>
                            </svg>
                            Pusaka ID
                        </span>
                    </div>
                    <?php 
                        $totalItems = count($order['items']);
                        
                        foreach ($order['items'] as $index => $item):
                            
                            if ($index === 1) {
                                echo '<div class="hidden-products-container" id="hidden-products-'.$order['order_id'].'">';
                            }
                    ?>
                        <div class="detail-product">
                            <img src="/<?php echo htmlspecialchars($item['main_image_path']);?>" alt="Product" class="detail-product-image">
                            <div class="detail-product-info">
                                <div class="detail-product-name"><?php echo htmlspecialchars($item['product_name']) ;?></div>
                                <div class="detail-product-qty"><?php echo $item['quantity'] . " x " . Helpers::formatRupiah($item['price_at_order']); ?></div>
                            </div>
                            <button class="detail-btn">Beli Lagi</button> </div>

                        <?php 
                            if ($index === $totalItems - 1 && $totalItems > 1) {
                                echo '</div>';
                            }
                        
                            endforeach; 
                        ?>
                        
                        <?php 
                        if ($totalItems > 1): 
                        ?>
                            <button class="toggle-products-btn" data-target="#hidden-products-<?php echo $order['order_id']; ?>">
                                <span>Lihat <?php echo $totalItems - 1; ?> produk lainnya</span>
                                <svg class="toggle-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 11L8 6L13 11" stroke="#03AC0E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        <?php endif; ?>
                </div>

                <!-- Info Pengiriman -->
                <div class="detail-section">
                    <div class="section-title">Info Pengiriman 
                        <a href="#" class="link-detail" style="float: right;">Lihat Detail</a>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Kurir</span>
                        <span class="detail-value">Kurir Rekomendasi - Reguler <span style="background: #e8f9f0; padding: 2px 6px; border-radius: 4px; font-size: 11px; color: #03ac0e;">terima instan</span></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">No Resi</span>
                        <span class="detail-value">
                            TKP01-KJRK1RHJ 
                            <span class="copy-icon" onclick="copyToClipboard('TKP01-KJRK1RHJ')">
                            <svg class="unf-icon css-4g6ai3" viewBox="0 0 24 24" width="20" height="20" fill="var(--color-icon-enabled, #2E3137)" data-testid="btnMarketplaceDetailRefNum" style="display: inline-block; vertical-align: middle;"><path fill-rule="evenodd" clip-rule="evenodd" d="M16.53 2.466a.76.76 0 0 1 .22.534.75.75 0 0 1-.75.75H6c-.19 0-.25.07-.25.25v14a.75.75 0 1 1-1.5 0V4A1.7 1.7 0 0 1 6 2.24h10c.2.003.39.084.53.226ZM9 5.24h9A1.7 1.7 0 0 1 19.75 7v13A1.69 1.69 0 0 1 18 21.74H9A1.69 1.69 0 0 1 7.25 20V7A1.7 1.7 0 0 1 9 5.24Zm9 15.01c.19 0 .25-.06.25-.25V7c0-.18-.06-.25-.25-.25H9c-.19 0-.25.07-.25.25v13c0 .19.06.25.25.25h9ZM16 9.24h-5a.75.75 0 1 0 0 1.5h5a.75.75 0 1 0 0-1.5Zm-5 4h3a.75.75 0 1 1 0 1.5h-3a.75.75 0 1 1 0-1.5Z"></path></svg>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Alamat</span>
                        <span class="detail-value"><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                    </div>

                    <?php if ($order['status'] == 'on_delivery'):?>
                        <div class="detail-row">
                        <span class="detail-label">Estimasi Pengiriman</span>
                        <span class="detail-value"><?php echo htmlspecialchars(Helpers::formatDate($order['delivery_time'])); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                 
                <?php
                    if ($order['status'] == "rejected") {
                        echo '               
                        <div class="detail-section">
                            <div class="section-title">Alasan Penolakan</div>
                            <div class="detail-row">
                                <span class = "detail-value" style ="color: #dc3545;">' . $order['reject_reason'] . '
                            </div>
                            </div>';
                    }
                ?>

                <!-- Rincian Pembayaran -->
                <div class="detail-section">
                    <div class="section-title">Rincian Pembayaran</div>
                    <div class="detail-row">
                        <span class="detail-label">Metode Pembayaran</span>
                        <span class="detail-value">Saldo</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Subtotal Harga Barang</span>
                        <span class="detail-value"><?php echo number_format($order['total_price']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Subtotal Pengiriman</span>
                        <span class="detail-value">Rp15.000</span>
                    </div>
                    <div class="detail-row" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e5e5e5;">
                        <span class="detail-label" style="font-weight: 700;">Total <?php echo ($order['status'] == "rejected" ? "Pengembalian" : "Belanja"); ?></span>
                        <span class="detail-value" style="font-weight: 700;"><?php echo number_format($order['total_price'] + 15000); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php endforeach; ?>

<div class="pagination-container" id="pagination-container">
    </div>