
document.addEventListener('DOMContentLoaded', function() {
    console.log('Navbar JS loaded');
    
    initUserDropdown();
    
    // Init top-up only for buyers and NOT on balance page (balance.js handles it there)
    const balanceDisplay = document.getElementById('balance-display');
    const isBalancePage = window.location.pathname.includes('/balance');
    
    if (balanceDisplay && balanceDisplay.dataset.role === 'buyer' && !isBalancePage) {
        initTopUpModal();
    } else if (isBalancePage) {
        console.log('Balance page detected - skipping navbar modal init');
        // Still allow clicking balance display on balance page
        if (balanceDisplay) {
            balanceDisplay.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Balance display clicked on balance page - using balance.js modal');
                // Check if balance.js has exposed the function
                if (typeof window.openTopUpModal === 'function') {
                    window.openTopUpModal();
                }
            });
        }
    }
});

/**
 * User Dropdown Toggle
 */
function initUserDropdown() {
    const userBtn = document.getElementById('user-btn');
    const dropdownMenu = document.getElementById('dropdown-menu');
    
    if (!userBtn || !dropdownMenu) {
        console.log('User dropdown elements not found');
        return;
    } 
    
    console.log('User dropdown initialized');
    const isActive = dropdownMenu.classList.contains('active');
    // Toggle dropdown
    userBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('User button clicked');
        const isActive = dropdownMenu.classList.contains('active');
        if (isActive) {
            // Close dropdown
            this.classList.remove('active');
            dropdownMenu.classList.remove('active');
            console.log('❌ Dropdown closed');
        } else {
            // Open dropdown
            this.classList.add('active');
            dropdownMenu.classList.add('active');
            console.log('✅ Dropdown opened');
        }
    });
    
    // Close on outside click
    document.addEventListener('click', function(e) {
        const isClickInside = userBtn.contains(e.target) || dropdownMenu.contains(e.target);
        
        if (!isClickInside && dropdownMenu.classList.contains('active')) {
            userBtn.classList.remove('active');
            dropdownMenu.classList.remove('active');
            console.log('🖱️ Outside click - dropdown closed');
        }
    });
    
    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            userBtn.classList.remove('active');
            dropdownMenu.classList.remove('active');
        }
    });
    dropdownMenu.addEventListener('click', function(e) {
        if (e.target.closest('.dropdown-item')) {
            console.log('📋 Dropdown item clicked');
            // Let the link navigate naturally
        }
    });
}



/**
 * Top-Up Modal Functions
 */
function initTopUpModal() {
    const balanceDisplay = document.getElementById('balance-display');
    const modal = document.getElementById('topup-modal');
    const closeBtn = document.getElementById('modal-close-btn');
    const form = document.getElementById('topup-form');
    const quickAmountBtns = document.querySelectorAll('.quick-amount-btn');
    
    if (!balanceDisplay || !modal) {
        console.log('Top-up modal elements not found');
        return;
    }
    
    console.log('Top-up modal initialized');
    
    // Open modal when clicking balance display
    balanceDisplay.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Balance display clicked - opening modal');
        openTopUpModal();
    });
    
    // Close button
    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Close button clicked');
            closeTopUpModal();
        });
    }
    
    // Close on backdrop click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            console.log('Backdrop clicked - closing modal');
            closeTopUpModal();
        }
    });
    
    // Quick amount buttons
    quickAmountBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const amount = this.dataset.amount;
            console.log('Quick amount clicked:', amount);
            setAmount(amount);
        });
    });
    
    // Form submit
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form submitted');
            handleTopUp(e);
        });
    }
    
    // ESC to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            console.log('ESC pressed - closing modal');
            closeTopUpModal();
        }
    });
}

function openTopUpModal() {
    const modal = document.getElementById('topup-modal');
    if (modal) {
        console.log('Opening top-up modal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Focus on input
        const input = document.getElementById('amount-input');
        if (input) {
            setTimeout(() => {
                input.focus();
            }, 100);
        }
    }
}

function closeTopUpModal() {
    const modal = document.getElementById('topup-modal');
    if (modal) {
        console.log('Closing top-up modal');
        modal.classList.remove('active');
        document.body.style.overflow = '';
        
        // Reset form
        const form = document.getElementById('topup-form');
        if (form) {
            form.reset();
        }
        
        // Remove selected state from quick buttons
        document.querySelectorAll('.quick-amount-btn').forEach(btn => {
            btn.classList.remove('selected');
        });
    }
}

function setAmount(amount) {
    const input = document.getElementById('amount-input');
    if (input) {
        input.value = amount;
        console.log('Amount set to:', amount);
        
        // Highlight selected button
        document.querySelectorAll('.quick-amount-btn').forEach(btn => {
            btn.classList.remove('selected');
            if (btn.dataset.amount === amount.toString()) {
                btn.classList.add('selected');
                console.log('Button selected:', btn.dataset.amount);
            }
        });
    }
}

function handleTopUp(e) {
    e.preventDefault();
    
    const amountInput = document.getElementById('amount-input');
    const amount = parseInt(amountInput.value);
    
    console.log('Processing top-up, amount:', amount);
    
    // Validation
    if (isNaN(amount) || amount < 10000) {
        Toast.error('Jumlah Tidak Valid', 'Minimum top-up adalah Rp 10.000');
        return;
    }
    
    const submitBtn = e.target.querySelector('.submit-topup');
    const originalText = submitBtn.textContent;
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';
    
    // Close modal first
    closeTopUpModal();
    
    // Show loading overlay
    LoadingOverlay.show('Memproses Top-Up...', 'Menambahkan Rp ' + formatNumber(amount) + ' ke saldo Anda');
    
    console.log('Sending top-up request...');
    
    // Use ajax.postJSON
    ajax.postJSON('/api/balance/topup', { amount: amount })
        .then(data => {
            console.log('Top-up response:', data);
            
            if (data.success) {
                // Update balance displays
                if (data.new_balance) {
                    updateBalanceDisplays(data.new_balance);
                }
                
                // Hide loading overlay
                LoadingOverlay.hide();
                
                // Show success toast
                Toast.success('Top-up Berhasil!', 'Saldo berhasil ditambahkan sebesar Rp ' + formatNumber(amount));
                
                // Reload to update balance after short delay
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                // Hide loading overlay
                LoadingOverlay.hide();
                
                // Show error toast
                Toast.error('Top-up Gagal', data.message || 'Gagal menambah saldo. Silakan coba lagi.');
                
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        })
        .catch(error => {
            console.error('Top-up error:', error);
            
            // Hide loading overlay
            LoadingOverlay.hide();
            
            // Show error toast
            Toast.error('Kesalahan Jaringan', error.message || 'Periksa koneksi internet Anda dan coba lagi.');
            
            // Re-enable button
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        });
}


function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

/**
 * Update all balance displays on the page
 */
function updateBalanceDisplays(newBalance) {
    const formattedBalance = 'Rp' + formatNumber(newBalance);
    
    // Update navbar balance
    const navbarBalance = document.getElementById('balance-display');
    if (navbarBalance) {
        const balanceSpan = navbarBalance.querySelector('.balance-amount');
        if (balanceSpan) {
            balanceSpan.textContent = formattedBalance;
            console.log('✅ Navbar balance updated to:', formattedBalance);
        }
    }
    
    // Update sidebar balance (in profile page)
    const sidebarBalance = document.getElementById('sidebar-balance-display');
    if (sidebarBalance) {
        sidebarBalance.textContent = formattedBalance;
        console.log('✅ Sidebar balance updated to:', formattedBalance);
    }
    
    // Update balance page display
    const balancePageAmount = document.querySelector('.saldo-amount');
    if (balancePageAmount) {
        balancePageAmount.textContent = formattedBalance;
        console.log('✅ Balance page amount updated to:', formattedBalance);
    }
}

// Expose functions globally (optional - for debugging)
window.openTopUpModal = openTopUpModal;
window.closeTopUpModal = closeTopUpModal;
window.setAmount = setAmount;
window.updateBalanceDisplays = updateBalanceDisplays;