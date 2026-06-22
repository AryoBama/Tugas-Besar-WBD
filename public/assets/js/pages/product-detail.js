
function increaseQty() {
    const input = document.getElementById('productQuantity');
    const max = parseInt(input.max);
    const current = parseInt(input.value);
    
    if (current < max) {
        input.value = current + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('productQuantity');
    const min = parseInt(input.min);
    const current = parseInt(input.value);
    
    if (current > min) {
        input.value = current - 1;
    }
}

function switchImage(imageSrc, thumbnail) {
    const mainImage = document.getElementById('mainProductImage');
    mainImage.src = imageSrc;
    
    // Update active state
    document.querySelectorAll('.thumbnail-item').forEach(item => {
        item.classList.remove('active');
    });
    thumbnail.classList.add('active');
}
async function addProductToCart(productId) {
    const quantityInput = document.getElementById('productQuantity');
    const quantity = parseInt(quantityInput?.value || 1);
    const button = document.getElementById('btnAddToCart');
    
    if (!productId || quantity < 1) {
        showToast('Data tidak valid', 'error');
        return;
    }
    
    if (button) {
        button.disabled = true;
        button.innerHTML = '<span class="spinner-small"></span> Menambahkan...';
    }
    showLoading();
    
    
        console.log('🛒 Adding to cart:', { product_id: productId, quantity: quantity });
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', quantity);


        await ajax.post('/cart/add', formData)
            .then(data => {
                console.log('📦 Response data:', data);
                
        
                hideLoading();
        
            if (data.success === true || data.status === 'success') {
                showToast(' Product added to cart successfully!', 'success');
                
                if (window.updateCartBadge) {
                    window.updateCartBadge(data.cart_count || data.count);
                } else if (window.fetchCartCount) {
                    window.fetchCartCount();
                }
                
                document.dispatchEvent(new CustomEvent('cartUpdated', {
                    detail: { count: data.cart_count || data.count || 0 }
                }));
                
                // Reset quantity
                if (quantityInput) {
                    quantityInput.value = 1;
                }
            } else {
                showToast('x ' + (data.message || 'Failed to add to cart'), 'error');
            }
        })
        .catch (error => {
            console.error('x Error adding to cart:', error);
            hideLoading();
            showToast('x Network error. Please try again.', 'error');
        })
        .finally(() => {
            // Re-enable button
            if (button) {
                button.disabled = false;
                button.innerHTML = '<span class="btn-icon">🛒</span><span class="btn-text">Add to Cart</span>';
            }
        });
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = type === 'success' ? '✅' : '❌';
    
    toast.innerHTML = `
        <div class="toast-icon">${icon}</div>
        <div class="toast-message">${message}</div>
    `;
    
    container.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(400px)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function showLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.style.display = 'flex';
    }
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

// ===== UPDATE CART BADGE =====
async function updateCartBadge() {
    ajax.get('/api/cart/count')
        .then(data => {
            const badge = document.querySelector('.cart-count-badge');
            if (badge && data.count !== undefined) {
                badge.textContent = data.count;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            }
        })
        .catch(error => {
            console.error('Error updating cart badge:', error);
        });
}

const style = document.createElement('style');
style.textContent = `
.spinner-small {
    display: inline-block;
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}
`;
document.head.appendChild(style);