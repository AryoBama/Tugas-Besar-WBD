<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
    header('Location: /login');
    exit;
}

$pageTitle = $page_title ?? 'Shopping Cart';
require_once BASE_PATH . '/src/views/layouts/header.php';
require_once BASE_PATH . '/src/views/layouts/navbar.php';
?>

<link rel="stylesheet" href="/assets/css/pages/cart.css">

<main class="cart-page">
    <div class="container">
        
        <!-- Cart Header -->
        <div class="cart-header">
            <h1>🛒 Shopping Cart</h1>
            <p class="cart-count"><?= $totalItems ?> item<?= $totalItems !== 1 ? 's' : '' ?> in your cart</p>
        </div>

        <?php if ($isEmpty): ?>
            
            <!-- Empty Cart State -->
            <div class="empty-cart">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                <h2>Your cart is empty</h2>
                <p>Start adding some amazing products to your cart!</p>
                <a href="/" class="btn-primary">Start Shopping</a>
            </div>

        <?php else: ?>

            <!-- Cart Content -->
            <div class="cart-content">
                
                <!-- Cart Items -->
                <div class="cart-items">
                    <?php foreach ($groupedCart as $storeCart): ?>
                        <?php $storeInfo = $storeCart['store_info'];?>
                        <!-- Store Group -->
                        <div class="store-group" data-store-id="<?= $storeInfo['store_id'] ?>">
                            
                            <!-- Store Header -->
                            <div class="store-header">
                                <?php if ($storeInfo['store_logo_path']): ?>
                                    <img src="/<?= htmlspecialchars($storeInfo['store_logo_path']) ?>" 
                                         alt="<?= htmlspecialchars($storeInfo['store_name']) ?>" 
                                         class="store-logo">
                                <?php else: ?>
                                    <div class="store-logo-placeholder">
                                        <?= strtoupper(substr($storeInfo['store_name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="store-info">
                                    <h2><?= htmlspecialchars($storeInfo['store_name']) ?></h2>
                                    <span class="item-count">
                                        <?= $storeCart['total_items'] ?> item<?= $storeCart['total_items'] !== 1 ? 's' : '' ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Store Items -->
                            <div class="store-items">
                                <?php foreach ($storeCart['items'] as $item): ?>
                                    
                                    <!-- Cart Item -->
                                    <div class="cart-item" 
                                         data-cart-id="<?= $item['cart_item_id'] ?>" 
                                         data-product-id="<?= $item['product_id'] ?>">
                                        
                                        <!-- Item Image -->
                                        <div class="item-image">
                                            <?php if ($item['main_image_path']): ?>
                                                <img src="/<?= htmlspecialchars($item['main_image_path']) ?>" 
                                                     alt="<?= htmlspecialchars($item['product_name']) ?>">
                                            <?php else: ?>
                                                <div class="no-image">No Image</div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Item Info -->
                                        <div class="item-info">
                                            <a href="/product/<?= $item['product_id'] ?>" class="item-name">
                                                <?= htmlspecialchars($item['product_name']) ?>
                                            </a>
                                            <p class="item-price">
                                                Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                            </p>
                                            <p class="item-stock">
                                                <?php if ($item['stock'] < 1): ?>
                                                    <span style="color: #e74c3c; font-weight: 600;">❌ Out of stock</span>
                                                <?php elseif ($item['quantity'] > $item['stock']): ?>
                                                    <span style="color: #ff9800; font-weight: 600;">⚠️ Only <?= $item['stock'] ?> left</span>
                                                <?php else: ?>
                                                    Stock: <?= $item['stock'] ?>
                                                <?php endif; ?>
                                            </p>
                                        </div>

                                        <!-- Quantity Controls -->
                                        <div class="item-quantity">
                                            <button type="button" 
                                                    class="qty-btn qty-decrease" 
                                                    data-cart-id="<?= $item['cart_item_id'] ?>"
                                                    aria-label="Decrease quantity"
                                                    <?= $item['quantity'] <= 1 ? 'disabled' : '' ?>>
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" />
                                                </svg>
                                            </button>
                                            
                                            <input type="number" 
                                                   class="qty-input" 
                                                   value="<?= $item['quantity'] ?>" 
                                                   min="1" 
                                                   max="<?= $item['stock'] ?>"
                                                   data-cart-id="<?= $item['cart_item_id'] ?>"
                                                   <?= $item['stock'] < 1 ? 'disabled' : '' ?>>
                                            
                                            <button type="button" 
                                                    class="qty-btn qty-increase" 
                                                    data-cart-id="<?= $item['cart_item_id'] ?>"
                                                    aria-label="Increase quantity"
                                                    <?= $item['quantity'] >= $item['stock'] || $item['stock'] < 1 ? 'disabled' : '' ?>>
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Item Subtotal -->
                                        <div class="item-subtotal">
                                            <p class="subtotal-label">Subtotal</p>
                                            <p class="subtotal-price">
                                                Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                            </p>
                                        </div>

                                        <!-- Remove Button -->
                                        <button type="button" 
                                                class="item-remove" 
                                                data-cart-id="<?= $item['cart_item_id'] ?>"
                                                title="Remove item">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>

                                    </div>
                                    
                                <?php endforeach; ?>
                            </div>

                            <!-- Store Total -->
                            <div class="store-total">
                                <span>Subtotal (<?= $storeInfo['store_name'] ?>)</span>
                                <span class="store-total-price" data-store-id="<?= $storeInfo['store_id'] ?>">
                                    Rp <?= number_format($storeCart['total'], 0, ',', '.') ?>
                                </span>
                            </div>

                        </div>
                        
                    <?php endforeach; ?>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    
                    <div class="summary-details">
                        <div class="summary-row">
                            <span>Total Items</span>
                            <span id="summary-total-items"><?= $totalItems ?></span>
                        </div>
                        
                        <div class="summary-row summary-total">
                            <span>Grand Total</span>
                            <span id="summary-grand-total"><?= $grandTotalFormatted ?></span>
                        </div>
                    </div>

                    <?php if ($hasProblems): ?>
                        <div style="background: #fee; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; color: #c0392b; font-weight: 600;">
                            ⚠️ Some items have stock issues. Please review before checkout.
                        </div>
                    <?php endif; ?>

                    <button type="button" 
                            class="btn-checkout" 
                            onclick="window.location.href='/checkout'"
                            <?= $hasProblems ? 'disabled' : '' ?>>
                        Proceed to Checkout
                    </button>
                    
                    <a href="/" class="btn-continue">Continue Shopping</a>
                </div>

            </div>

        <?php endif; ?>

    </div>
</main>

<!-- Remove Confirmation Modal -->
<div class="modal" id="remove-modal">
    <div class="modal-content">
        <h2>Remove Item?</h2>
        <p>Are you sure you want to remove this item from your cart?</p>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" id="remove-cancel">Cancel</button>
            <button type="button" class="btn-confirm" id="remove-confirm">Remove</button>
        </div>
    </div>
</div>

<script src="/assets/js/pages/cart.js"></script>
<script src="/assets/js/utils/ajax.js"></script>

<?php require_once BASE_PATH . '/src/views/layouts/footer.php'; ?>