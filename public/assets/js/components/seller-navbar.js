/**
 * Seller Navbar JavaScript
 * Handles seller navigation interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('🏪 Seller Navbar JS loaded');
    
    initSellerUserDropdown();
    initSellerMobileMenu();
});

/**
 * Initialize Seller User Dropdown
 */
function initSellerUserDropdown() {
    const userBtn = document.getElementById('seller-user-btn');
    const dropdownMenu = document.getElementById('seller-dropdown-menu');
    
    if (!userBtn || !dropdownMenu) {
        console.log('⚠️ Seller dropdown elements not found');
        return;
    }
    
    console.log('✅ Seller user dropdown initialized');
    
    // Toggle dropdown on button click
    userBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isActive = dropdownMenu.classList.contains('active');
        
        if (isActive) {
            closeSellerDropdown();
            console.log('❌ Seller dropdown closed');
        } else {
            openSellerDropdown();
            console.log('✅ Seller dropdown opened');
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!userBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
            if (dropdownMenu.classList.contains('active')) {
                closeSellerDropdown();
                console.log('🖱️ Outside click - seller dropdown closed');
            }
        }
    });
    
    // Close dropdown on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && dropdownMenu.classList.contains('active')) {
            closeSellerDropdown();
            console.log('⌨️ ESC key - seller dropdown closed');
        }
    });
    
    // Allow dropdown items to navigate
    dropdownMenu.addEventListener('click', function(e) {
        if (e.target.closest('.seller-dropdown-item')) {
            console.log('📋 Seller dropdown item clicked - navigating...');
            // Let the link navigate naturally
        }
    });
}

/**
 * Open Seller Dropdown
 */
function openSellerDropdown() {
    const userBtn = document.getElementById('seller-user-btn');
    const dropdownMenu = document.getElementById('seller-dropdown-menu');
    
    if (userBtn && dropdownMenu) {
        userBtn.classList.add('active');
        dropdownMenu.classList.add('active');
    }
}

/**
 * Close Seller Dropdown
 */
function closeSellerDropdown() {
    const userBtn = document.getElementById('seller-user-btn');
    const dropdownMenu = document.getElementById('seller-dropdown-menu');
    
    if (userBtn && dropdownMenu) {
        userBtn.classList.remove('active');
        dropdownMenu.classList.remove('active');
    }
}

/**
 * Initialize Seller Mobile Menu
 */
function initSellerMobileMenu() {
    const mobileToggle = document.getElementById('seller-mobile-toggle');
    const mobileNav = document.getElementById('seller-mobile-nav');
    
    if (!mobileToggle || !mobileNav) {
        console.log('⚠️ Seller mobile menu elements not found');
        return;
    }
    
    console.log('✅ Seller mobile menu initialized');
    
    // Toggle mobile menu
    mobileToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isActive = mobileNav.classList.contains('active');
        
        if (isActive) {
            closeSellerMobileMenu();
            console.log('❌ Seller mobile menu closed');
        } else {
            openSellerMobileMenu();
            console.log('✅ Seller mobile menu opened');
        }
    });
    
    // Close mobile menu when clicking a link
    const mobileLinks = mobileNav.querySelectorAll('.seller-mobile-link');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function() {
            console.log('📱 Mobile link clicked - closing menu');
            closeSellerMobileMenu();
        });
    });
    
    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mobileNav.classList.contains('active')) {
            closeSellerMobileMenu();
            console.log('⌨️ ESC key - seller mobile menu closed');
        }
    });
    
    // Close on window resize to desktop
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth > 768 && mobileNav.classList.contains('active')) {
                closeSellerMobileMenu();
                console.log('🖥️ Resized to desktop - mobile menu closed');
            }
        }, 250);
    });
}

/**
 * Open Seller Mobile Menu
 */
function openSellerMobileMenu() {
    const mobileToggle = document.getElementById('seller-mobile-toggle');
    const mobileNav = document.getElementById('seller-mobile-nav');
    
    if (mobileToggle && mobileNav) {
        mobileToggle.classList.add('active');
        mobileNav.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

/**
 * Close Seller Mobile Menu
 */
function closeSellerMobileMenu() {
    const mobileToggle = document.getElementById('seller-mobile-toggle');
    const mobileNav = document.getElementById('seller-mobile-nav');
    
    if (mobileToggle && mobileNav) {
        mobileToggle.classList.remove('active');
        mobileNav.classList.remove('active');
        document.body.style.overflow = '';
    }
}

/**
 * Update Seller Balance Display
 * Called from external scripts when balance changes
 */
function updateSellerBalance(newBalance) {
    const balanceElements = document.querySelectorAll('.seller-balance-display .balance-amount');
    const formattedBalance = formatRupiah(newBalance);
    
    balanceElements.forEach(element => {
        element.textContent = formattedBalance;
    });
    
    console.log('💰 Seller balance updated to:', formattedBalance);
}

/**
 * Format number to Rupiah
 */
function formatRupiah(amount) {
    return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Expose functions globally for external access
window.openSellerDropdown = openSellerDropdown;
window.closeSellerDropdown = closeSellerDropdown;
window.openSellerMobileMenu = openSellerMobileMenu;
window.closeSellerMobileMenu = closeSellerMobileMenu;
window.updateSellerBalance = updateSellerBalance;
