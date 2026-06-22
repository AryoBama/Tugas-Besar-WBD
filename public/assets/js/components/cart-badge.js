

(function() {
    'use strict';

    console.log('🛒 Cart Badge component loaded');

   
    function updateCartBadge(count) {
        const badge = document.getElementById('cart-badge');
        
        if (!badge) {
            console.warn('Cart badge element not found');
            return;
        }

        console.log('📊 Updating cart badge to:', count);

        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'flex';
        
            badge.style.animation = 'none';
            setTimeout(() => {
                badge.style.animation = 'badgePop 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            }, 10);
        } else {
            badge.style.display = 'none';
        }
    }


    async function fetchCartCount() {
        const formData = new FormData(this); 

        try {
            await ajax.get('/cart/count', formData)
                .then(data => {
                    if (data.status === 'success') {
                        updateCartBadge(data.count);
                    }
                })
                .catch(error => {
                    console.error('Error fetching cart count:', error);
            });
        }
        catch{
            console.error('Error fetching cart count');
        }
            
        
    }

    document.addEventListener('cartUpdated', function(e) {
        console.log('📢 Cart updated event received:', e.detail);
        
        if (e.detail && typeof e.detail.count !== 'undefined') {
            updateCartBadge(e.detail.count);
        } else {

            fetchCartCount();
        }
    });


    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Cart badge initialized');
        
        fetchCartCount();
    });

    window.updateCartBadge = updateCartBadge;
    window.fetchCartCount = fetchCartCount;

})();