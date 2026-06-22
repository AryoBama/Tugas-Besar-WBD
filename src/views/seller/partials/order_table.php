<?php
use App\Utils\Helpers;
?>

<?php if (empty($orders)): ?>
    <div class="empty-state" style="padding: 40px; text-align: center;">
        <div class="empty-icon">📦</div>
        <div class="empty-title">Belum Ada Pesanan</div>
        <div class="empty-text">Pesanan dengan status ini akan muncul di sini</div>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Tanggal</th>
                <th>Buyer</th>
                <th>Produk</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><span class="order-id"><?php echo htmlspecialchars($order['order_id']); ?></span></td>
                    <td><?php echo Helpers::formatDate($order['created_at']); ?></td>
                    <td>
                        <div class="buyer-info">
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($order['buyer_name']); ?></div>
                        </div>
                    </td>
                    <td>
                        <div class="product-list">
                            <?php if (!empty($order['items'])): ?>
                                <?php foreach ($order['items'] as $item): ?>
                                    <div class="product-item">
                                        <img src="/<?php echo htmlspecialchars($item['main_image_path']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-img">
                                        <div class="product-details">
                                            <div class="product-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                            <div class="product-qty"><?php echo $item['quantity']; ?>x <?php echo Helpers::formatRupiah($item['price_at_order']); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <span class="price">Rp <?php echo number_format($order['total_price']); ?></span>
                    </td>
                    <td>
                        <?php echo Helpers::renderStatusBadge($order['status']); ?>
                    </td>
                    <td>
                        <?php echo Helpers::renderSellerActionButtons($order); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>