document.addEventListener('DOMContentLoaded', function() {
    console.log('🛒 Cart page loaded');
    
    initQuantityControls();
    initRemoveButtons();
    initRemoveModal();
});


function initQuantityControls() {
    document.querySelectorAll('.qty-decrease').forEach(btn => {
        btn.addEventListener('click', function() {
            const cartId = this.dataset.cartId;
            const input = document.querySelector(`.qty-input[data-cart-id="${cartId}"]`);
            const currentQty = parseInt(input.value);
            
            if (currentQty > 1) {
                updateQuantity(cartId, currentQty - 1);
            }
        });
    });


    document.querySelectorAll('.qty-increase').forEach(btn => {
        btn.addEventListener('click', function() {
            const cartId = this.dataset.cartId;
            const input = document.querySelector(`.qty-input[data-cart-id="${cartId}"]`);
            const currentQty = parseInt(input.value);
            const maxQty = parseInt(input.max);
            
            if (currentQty < maxQty) {
                updateQuantity(cartId, currentQty + 1);
            } else {
                showNotification('Maximum stock reached', 'warning');
            }
        });
    });

    let inputTimeout;
    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(inputTimeout);
            
            const cartId = this.dataset.cartId;
            let newQty = parseInt(this.value);
            const maxQty = parseInt(this.max);

            // Validate
            if (isNaN(newQty) || newQty < 1) {
                newQty = 1;
                this.value = 1;
            } else if (newQty > maxQty) {
                newQty = maxQty;
                this.value = maxQty;
                showNotification(`Maximum stock is ${maxQty}`, 'warning');
            }

            // Debounce - wait 800ms after user stops typing
            inputTimeout = setTimeout(() => {
                updateQuantity(cartId, newQty);
            }, 800);
        });

        // On blur, ensure valid value
        input.addEventListener('blur', function() {
            let newQty = parseInt(this.value);
            const maxQty = parseInt(this.max);

            if (isNaN(newQty) || newQty < 1) {
                newQty = 1;
            } else if (newQty > maxQty) {
                newQty = maxQty;
            }

            this.value = newQty;
        });
    });
}


function updateQuantity(cartId, newQuantity) {
    const cartItem = document.querySelector(`.cart-item[data-cart-id="${cartId}"]`);
    const input = cartItem.querySelector('.qty-input');
    const decreaseBtn = cartItem.querySelector('.qty-decrease');
    const increaseBtn = cartItem.querySelector('.qty-increase');
    const subtotalEl = cartItem.querySelector('.subtotal-price');
    
    const priceText = cartItem.querySelector('.item-price').textContent;
    const price = parseInt(priceText.replace(/\D/g, ''));

    const oldQuantity = parseInt(input.value);
    const oldSubtotal = price * oldQuantity;
    
    input.value = newQuantity;
    const newSubtotal = price * newQuantity;
    subtotalEl.textContent = 'Rp ' + formatNumber(newSubtotal);
    
    // Update buttons state
    decreaseBtn.disabled = newQuantity <= 1;
    increaseBtn.disabled = newQuantity >= parseInt(input.max);

    // Show loading state
    cartItem.classList.add('loading');

    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', newQuantity);

    ajax.post('/cart/update', formData)
        .then(data => {
            cartItem.classList.remove('loading');

            if (data.status === 'success') {
                console.log('✅ Cart updated successfully:', data);

                // Update subtotal with server response (to ensure accuracy)
                if (data.new_subtotal_formatted) {
                    subtotalEl.textContent = data.new_subtotal_formatted;
                }

                // Update store total and grand total
                updateTotals(cartItem, data);

                // Update cart badge
                if (data.cart_count !== undefined) {
                    updateCartBadge(data.cart_count);
                    
                    // Dispatch event for other components
                    document.dispatchEvent(new CustomEvent('cartUpdated', {
                        detail: { count: data.cart_count }
                    }));
                }

                showNotification('Cart updated', 'success');

            } else {
                // ❌ ROLLBACK on error
                console.error('Failed to update cart:', data.message);
                rollbackQuantityUpdate(input, subtotalEl, decreaseBtn, increaseBtn, oldQuantity, oldSubtotal);
                showNotification(data.message || 'Failed to update cart', 'error');
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
            cartItem.classList.remove('loading');
            
            rollbackQuantityUpdate(input, subtotalEl, decreaseBtn, increaseBtn, oldQuantity, oldSubtotal);
            showNotification(error.message || 'Network error. Please try again.', 'error');
        });
}


function rollbackQuantityUpdate(input, subtotalEl, decreaseBtn, increaseBtn, oldQuantity, oldSubtotal) {
    input.value = oldQuantity;
    subtotalEl.textContent = 'Rp ' + formatNumber(oldSubtotal);
    decreaseBtn.disabled = oldQuantity <= 1;
    increaseBtn.disabled = oldQuantity >= parseInt(input.max);
}

/**
 * Update Store Total and Grand Total
 */
function updateTotals(cartItem, data) {
    // Update store total
    const storeGroup = cartItem.closest('.store-group');
    if (storeGroup) {
        const storeId = storeGroup.dataset.storeId;
        
        // Recalculate store total from all items in this store
        let storeTotal = 0;
        storeGroup.querySelectorAll('.cart-item').forEach(item => {
            const subtotalText = item.querySelector('.subtotal-price').textContent;
            const subtotal = parseInt(subtotalText.replace(/\D/g, ''));
            storeTotal += subtotal;
        });

        const storeTotalEl = storeGroup.querySelector('.store-total-price');
        if (storeTotalEl) {
            storeTotalEl.textContent = 'Rp ' + formatNumber(storeTotal);
        }
    }

    // Update grand total
    if (data.cart_total_formatted) {
        const grandTotalEl = document.getElementById('summary-grand-total');
        if (grandTotalEl) {
            grandTotalEl.textContent = data.cart_total_formatted;
        }
    } else {
        // Recalculate grand total from all store totals
        let grandTotal = 0;
        document.querySelectorAll('.store-total-price').forEach(el => {
            const total = parseInt(el.textContent.replace(/\D/g, ''));
            grandTotal += total;
        });

        const grandTotalEl = document.getElementById('summary-grand-total');
        if (grandTotalEl) {
            grandTotalEl.textContent = 'Rp ' + formatNumber(grandTotal);
        }
    }
}

/**
 * Initialize Remove Buttons
 */
let cartIdToRemove = null;

function initRemoveButtons() {
    document.querySelectorAll('.item-remove').forEach(btn => {
        btn.addEventListener('click', function() {
            cartIdToRemove = this.dataset.cartId;
            showRemoveModal();
        });
    });
}

/**
 * Initialize Remove Modal
 */
function initRemoveModal() {
    const modal = document.getElementById('remove-modal');
    const cancelBtn = document.getElementById('remove-cancel');
    const confirmBtn = document.getElementById('remove-confirm');

    if (cancelBtn) {
        cancelBtn.addEventListener('click', hideRemoveModal);
    }

    if (confirmBtn) {
        confirmBtn.addEventListener('click', function() {
            if (cartIdToRemove) {
                removeItem(cartIdToRemove);
            }
        });
    }

    // Close on backdrop click
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideRemoveModal();
            }
        });
    }

    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
            hideRemoveModal();
        }
    });
}

function showRemoveModal() {
    const modal = document.getElementById('remove-modal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function hideRemoveModal() {
    const modal = document.getElementById('remove-modal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
        cartIdToRemove = null;
    }
}

/**
 * Remove Item from Cart
 */
function removeItem(cartId) {
    hideRemoveModal();

    const cartItem = document.querySelector(`.cart-item[data-cart-id="${cartId}"]`);
    if (!cartItem) return;

    const storeGroup = cartItem.closest('.store-group');

    // Show loading
    cartItem.classList.add('loading');

    const formData = new FormData();
    formData.append('cart_id', cartId);
    ajax.post('/cart/delete', formData)
        .then(data => {
            if (data.status === 'success') {
                console.log('✅ Item removed successfully');

                // ✅ ANIMATE REMOVE
                cartItem.style.transition = 'all 0.3s ease';
                cartItem.style.opacity = '0';
                cartItem.style.transform = 'translateX(-20px)';

                setTimeout(() => {
                    cartItem.remove();

                    // Check if store has no more items
                    const remainingItems = storeGroup.querySelectorAll('.cart-item');
                    
                    if (remainingItems.length === 0) {
                        // Remove entire store group
                        storeGroup.style.transition = 'all 0.3s ease';
                        storeGroup.style.opacity = '0';
                        
                        setTimeout(() => {
                            storeGroup.remove();
                            checkEmptyCart();
                        }, 300);
                    } else {
                        // Update store item count
                        const itemCountEl = storeGroup.querySelector('.item-count');
                        if (itemCountEl) {
                            const count = remainingItems.length;
                            itemCountEl.textContent = `${count} item${count !== 1 ? 's' : ''}`;
                        }

                        // Recalculate store total
                        let storeTotal = 0;
                        remainingItems.forEach(item => {
                            const subtotalText = item.querySelector('.subtotal-price').textContent;
                            const subtotal = parseInt(subtotalText.replace(/\D/g, ''));
                            storeTotal += subtotal;
                        });

                        const storeTotalEl = storeGroup.querySelector('.store-total-price');
                        if (storeTotalEl) {
                            storeTotalEl.textContent = 'Rp ' + formatNumber(storeTotal);
                        }
                    }

                    // Update grand total
                    if (data.cart_total_formatted) {
                        const grandTotalEl = document.getElementById('summary-grand-total');
                        if (grandTotalEl) {
                            grandTotalEl.textContent = data.cart_total_formatted;
                        }
                    }

                    // Update cart badge
                    if (data.cart_count !== undefined) {
                        updateCartBadge(data.cart_count);
                        
                        // Update header count
                        const headerCount = document.querySelector('.cart-count');
                        if (headerCount) {
                            headerCount.textContent = `${data.cart_count} item${data.cart_count !== 1 ? 's' : ''} in your cart`;
                        }

                        // Update summary items count
                        const summaryItems = document.getElementById('summary-total-items');
                        if (summaryItems) {
                            summaryItems.textContent = data.cart_count;
                        }

                        // Dispatch event
                        document.dispatchEvent(new CustomEvent('cartUpdated', {
                            detail: { count: data.cart_count }
                        }));
                    }

                    showNotification('Item removed from cart', 'success');
                }, 300);

            } else {
                cartItem.classList.remove('loading');
                showNotification(data.message || 'Failed to remove item', 'error');
            }
        })
        .catch(error => {
            console.error('Error removing item:', error);
            cartItem.classList.remove('loading');
            showNotification('Network error. Please try again.', 'error');
        });
}

function checkEmptyCart() {
    const cartItems = document.querySelector('.cart-items');
    const storeGroups = cartItems ? cartItems.querySelectorAll('.store-group') : [];

    if (storeGroups.length === 0) {
        // Reload to show empty state
        window.location.reload();
    }
}


function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}


function showNotification(message, type = 'info') {
    document.querySelectorAll('.notification').forEach(n => n.remove());

    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    const colors = {
        success: '#42b549',
        error: '#e74c3c',
        warning: '#ff9800',
        info: '#2196F3'
    };

    notification.style.cssText = `
        position: fixed;
        top: 90px;
        right: 20px;
        background: ${colors[type] || colors.info};
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10001;
        font-weight: 600;
        font-size: 14px;
        animation: slideInRight 0.3s ease;
        max-width: 350px;
    `;

    document.body.appendChild(notification);

    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add notification animations
if (!document.querySelector('#notification-styles')) {
    const style = document.createElement('style');
    style.id = 'notification-styles';
    style.textContent = `
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
    `;
    document.head.appendChild(style);
}