<?php
use App\Utils\Helpers;
?>

<div class="detail-section">
    <div class="detail-label">Order ID</div>
    <div class="detail-value order-id"><?php echo htmlspecialchars($order['order_id']); ?></div>
</div>

<div class="detail-section">
    <div class="detail-label">Tanggal Pembelian</div>
    <div class="detail-value">
        <?php echo Helpers::formatDate($order['created_at']); ?>,
        <?php echo Helpers::toIndonesianTime($order['created_at']); ?>
    </div>
</div>

<div class="detail-section">
    <div class="detail-label">Informasi Buyer</div>
    <div class="detail-value">
        <strong><?php echo htmlspecialchars($order['buyer_name']); ?></strong><br>
        </div>
</div>

<div class="detail-section">
    <div class="detail-label">Alamat Pengiriman</div>
    <div class="detail-value"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></div>
</div>

<div class="detail-section">
    <div class="detail-label">Produk Dipesan</div>
    <div class="product-list">
        <?php foreach ($order['items'] as $item): ?>
            <div class="product-item" style="margin-bottom: 12px;">
                <img src="/<?php echo htmlspecialchars($item['main_image_path']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-img">
                <div class="product-details">
                    <div class="product-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                    <div class="product-qty">
                        <?php echo $item['quantity']; ?>x Rp <?php echo number_format($item['price_at_order']); ?>
                    </div>
                </div>
                <div style="font-weight: 600; margin-left: auto;">
                    Rp <?php echo number_format($item['subtotal']); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="detail-section">
    <div class="detail-label">Total Pembayaran</div>
    <div class="detail-value" style="font-size: 20px; font-weight: 700; color: #03ac0e;">
        Rp <?php echo number_format($order['total_price']); ?>
    </div>
</div>

<?php if (!empty($order['delivery_time'])): ?>
    <div class="detail-section">
        <div class="detail-label">Estimasi Pengiriman</div>
        <div class="detail-value"><?php echo Helpers::formatDate($order['delivery_time']); ?></div>
    </div>
<?php endif; ?>

<?php if (!empty($order['reject_reason'])): ?>
    <div class="detail-section">
        <div class="detail-label">Alasan Penolakan</div>
        <div class="detail-value" style="color: #dc3545;"><?php echo htmlspecialchars($order['reject_reason']); ?></div>
    </div>
<?php endif; ?>