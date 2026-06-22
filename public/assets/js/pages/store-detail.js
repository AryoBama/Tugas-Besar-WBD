/**
 * Store Detail Page - Main Controller
 * Tokopedia-style store detail functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initFilterToggle();
    initSearch();
    initFilters();
    initPagination();
    
    console.log('Store Detail Page Initialized for Store ID:', window.STORE_ID);
});

/**
 * Initialize Mobile Filter Toggle
 */
function initFilterToggle() {
    const filterToggle = document.getElementById('filter-toggle');
    const filterSidebar = document.getElementById('filter-sidebar');
    const filterClose = document.getElementById('filter-close');
    
    if (!filterToggle || !filterSidebar) return;
    
    // Create overlay element
    const overlay = document.createElement('div');
    overlay.className = 'filter-overlay';
    document.body.appendChild(overlay);
    
    // Toggle filter sidebar (mobile)
    filterToggle.addEventListener('click', function() {
        filterSidebar.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    
    // Close filter sidebar
    function closeFilter() {
        filterSidebar.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    if (filterClose) {
        filterClose.addEventListener('click', closeFilter);
    }
    
    overlay.addEventListener('click', closeFilter);
    
    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && filterSidebar.classList.contains('active')) {
            closeFilter();
        }
    });
}


function initSearch() {
    const searchInput = document.getElementById('search-input');
    const searchButton = document.getElementById('search-button');
    
    if (!searchInput) return;
    
    let searchTimeout;
    
    // Search on input with debounce
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(this.value.trim());
        }, 300);
    });
    
    // Search on button click
    if (searchButton) {
        searchButton.addEventListener('click', function() {
            performSearch(searchInput.value.trim());
        });
    }
    
    // Search on Enter key
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performSearch(this.value.trim());
        }
    });
}


function performSearch(query) {
    const productsGrid = document.getElementById('products-grid');
    const productCards = productsGrid.querySelectorAll('.product-card');
    const resultsText = document.getElementById('results-text');
    
    let visibleCount = 0;
    const searchLower = query.toLowerCase();
    
    productCards.forEach(card => {
        const productName = card.querySelector('.product-name')?.textContent.toLowerCase() || '';
        const productCategory = card.querySelector('.product-category')?.textContent.toLowerCase() || '';
        
        const matches = !query || 
                       productName.includes(searchLower) || 
                       productCategory.includes(searchLower);
        
        card.style.display = matches ? '' : 'none';
        if (matches) visibleCount++;
    });
    
    // Update results text
    if (resultsText) {
        if (query) {
            resultsText.textContent = `Found ${visibleCount} product${visibleCount !== 1 ? 's' : ''} for "${query}"`;
        } else {
            resultsText.textContent = 'Showing all products from this store';
        }
    }
    
    // Update product count in sidebar
    updateProductCount(visibleCount);
    
    // Show no results if needed
    showNoResults(visibleCount === 0 && productCards.length > 0);
}


function initFilters() {
    const categoryRadios = document.querySelectorAll('#category-filter input[type="radio"]');
    const minPriceInput = document.getElementById('min-price');
    const maxPriceInput = document.getElementById('max-price');
    const sortSelect = document.getElementById('sort-select');
    const resetButton = document.getElementById('reset-filters');
    const applyButton = document.getElementById('apply-filters');
    
    // Apply filters on button click
    if (applyButton) {
        applyButton.addEventListener('click', applyFilters);
    }
    
    // Reset filters
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset category
            categoryRadios.forEach(radio => {
                if (radio.value === '') radio.checked = true;
            });
            
            // Reset price range
            if (minPriceInput) minPriceInput.value = '';
            if (maxPriceInput) maxPriceInput.value = '';
            
            // Reset sort
            if (sortSelect) sortSelect.value = 'newest';
            
            // Reset search
            const searchInput = document.getElementById('search-input');
            if (searchInput) searchInput.value = '';
            
            // Apply reset
            applyFilters();
        });
    }
    
    // Auto-apply on sort change
    if (sortSelect) {
        sortSelect.addEventListener('change', applyFilters);
    }
    
    // Enter key on price inputs
    [minPriceInput, maxPriceInput].forEach(input => {
        if (input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    applyFilters();
                }
            });
        }
    });
}


function applyFilters() {
    const productsGrid = document.getElementById('products-grid');
    const productCards = Array.from(productsGrid.querySelectorAll('.product-card'));
    
    // Get filter values
    const selectedCategory = document.querySelector('#category-filter input[type="radio"]:checked')?.value || '';
    const minPrice = parseFloat(document.getElementById('min-price')?.value) || 0;
    const maxPrice = parseFloat(document.getElementById('max-price')?.value) || Infinity;
    const sortBy = document.getElementById('sort-select')?.value || 'newest';
    const searchQuery = document.getElementById('search-input')?.value.toLowerCase() || '';
    
    // Filter products
    let filteredCards = productCards.filter(card => {
        // Category filter
        if (selectedCategory) {
            const categoryInput = card.querySelector('.product-category');
            if (!categoryInput || !categoryInput.textContent.includes(selectedCategory)) {
                return false;
            }
        }
        
        // Price filter
        const priceText = card.querySelector('.product-price')?.textContent || '';
        const price = parseFloat(priceText.replace(/[^0-9]/g, ''));
        if (price < minPrice || price > maxPrice) {
            return false;
        }
        
        // Search filter
        if (searchQuery) {
            const name = card.querySelector('.product-name')?.textContent.toLowerCase() || '';
            const category = card.querySelector('.product-category')?.textContent.toLowerCase() || '';
            if (!name.includes(searchQuery) && !category.includes(searchQuery)) {
                return false;
            }
        }
        
        return true;
    });
    
    // Sort products
    filteredCards = sortProducts(filteredCards, sortBy);
    
    // Hide all cards first
    productCards.forEach(card => card.style.display = 'none');
    
    // Show filtered and sorted cards
    filteredCards.forEach(card => {
        card.style.display = '';
        productsGrid.appendChild(card); // Re-append to change order
    });
    
    // Update UI
    const resultsText = document.getElementById('results-text');
    if (resultsText) {
        resultsText.textContent = `Showing ${filteredCards.length} product${filteredCards.length !== 1 ? 's' : ''}`;
    }
    
    updateProductCount(filteredCards.length);
    showNoResults(filteredCards.length === 0 && productCards.length > 0);
    
    // Close mobile filter
    const filterSidebar = document.getElementById('filter-sidebar');
    if (filterSidebar && window.innerWidth <= 768) {
        filterSidebar.classList.remove('active');
        document.querySelector('.filter-overlay')?.classList.remove('active');
        document.body.style.overflow = '';
    }
}


function sortProducts(cards, sortBy) {
    const sorted = [...cards];
    
    sorted.sort((a, b) => {
        switch(sortBy) {
            case 'price-asc':
                return getPrice(a) - getPrice(b);
            case 'price-desc':
                return getPrice(b) - getPrice(a);
            case 'name-asc':
                return getName(a).localeCompare(getName(b));
            case 'name-desc':
                return getName(b).localeCompare(getName(a));
            case 'oldest':
                return getProductId(a) - getProductId(b);
            case 'newest':
            default:
                return getProductId(b) - getProductId(a);
        }
    });
    
    return sorted;
}


function getPrice(card) {
    const priceText = card.querySelector('.product-price')?.textContent || '';
    return parseFloat(priceText.replace(/[^0-9]/g, '')) || 0;
}


function getName(card) {
    return card.querySelector('.product-name')?.textContent || '';
}


function getProductId(card) {
    return parseInt(card.dataset.productId) || 0;
}


function updateProductCount(count) {
    const totalProducts = document.getElementById('total-products');
    if (totalProducts) {
        totalProducts.textContent = `${count} Product${count !== 1 ? 's' : ''}`;
    }
}


function showNoResults(show) {
    const productsGrid = document.getElementById('products-grid');
    let noResultsDiv = productsGrid.querySelector('.no-results-search');
    
    if (show) {
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.className = 'no-products no-results-search';
            noResultsDiv.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <h3>No Products Found</h3>
                <p>Try adjusting your search or filters</p>
            `;
            productsGrid.appendChild(noResultsDiv);
        }
        noResultsDiv.style.display = 'block';
    } else if (noResultsDiv) {
        noResultsDiv.style.display = 'none';
    }
}

function initPagination() {
    const paginationContainer = document.getElementById('pagination-container');
    if (!paginationContainer) return;
    
}

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}
/**
 * Store Detail Page - Main Controller
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('Store Detail Page Loaded');
    console.log('Store ID:', window.STORE_ID);
    console.log('Store Name:', window.STORE_NAME);
    
    initFilterToggle();
    initSearch();
    initFilters();
    initPagination();
});

/**
 * ✅ Initialize Mobile Filter Toggle
 */
function initFilterToggle() {
    const filterToggle = document.getElementById('filter-toggle');
    const filterSidebar = document.getElementById('filter-sidebar');
    const filterClose = document.getElementById('filter-close');
    const filterOverlay = document.getElementById('filter-overlay');

    if (!filterToggle || !filterSidebar) return;

    // Open filter
    filterToggle.addEventListener('click', function() {
        filterSidebar.classList.add('active');
        if (filterOverlay) {
            filterOverlay.classList.add('active');
        }
        document.body.style.overflow = 'hidden'; // Prevent scroll
    });

    // Close filter
    function closeFilter() {
        filterSidebar.classList.remove('active');
        if (filterOverlay) {
            filterOverlay.classList.remove('active');
        }
        document.body.style.overflow = ''; // Restore scroll
    }

    if (filterClose) {
        filterClose.addEventListener('click', closeFilter);
    }

    if (filterOverlay) {
        filterOverlay.addEventListener('click', closeFilter);
    }

    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && filterSidebar.classList.contains('active')) {
            closeFilter();
        }
    });
}

/**
 * Initialize Search
 */
function initSearch() {
    const searchInput = document.getElementById('search-input');
    const searchButton = document.getElementById('search-button');

    if (!searchInput) return;

    // Search on button click
    if (searchButton) {
        searchButton.addEventListener('click', function() {
            performSearch(searchInput.value.trim());
        });
    }

    // Search on Enter key
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch(searchInput.value.trim());
        }
    });

    // Live search with debounce
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(searchInput.value.trim());
        }, 300);
    });
}

/**
 * Perform Search
 */
function performSearch(query) {
    const productCards = document.querySelectorAll('.product-card');
    let visibleCount = 0;

    productCards.forEach(card => {
        const productName = card.querySelector('.product-name').textContent.toLowerCase();
        const categoryName = card.dataset.category?.toLowerCase() || '';

        if (query === '' || 
            productName.includes(query.toLowerCase()) || 
            categoryName.includes(query.toLowerCase())) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    updateProductCount(visibleCount);
    showNoResults(visibleCount === 0);
}

/**
 * Initialize Filters
 */
function initFilters() {
    const categoryFilter = document.getElementById('category-filter');
    const minPriceInput = document.getElementById('min-price');
    const maxPriceInput = document.getElementById('max-price');
    const sortSelect = document.getElementById('sort-select');
    const applyButton = document.getElementById('apply-filters');
    const resetButton = document.getElementById('reset-filters');

    // Apply filters
    if (applyButton) {
        applyButton.addEventListener('click', applyFilters);
    }

    // Reset filters
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            // Reset category
            if (categoryFilter) {
                const allCategoryRadio = categoryFilter.querySelector('input[value=""]');
                if (allCategoryRadio) allCategoryRadio.checked = true;
            }

            // Reset price
            if (minPriceInput) minPriceInput.value = '';
            if (maxPriceInput) maxPriceInput.value = '';

            // Reset sort
            if (sortSelect) sortSelect.value = 'newest';

            // Reset search
            const searchInput = document.getElementById('search-input');
            if (searchInput) searchInput.value = '';

            // Show all products
            applyFilters();
        });
    }

    // Auto-apply on sort change
    if (sortSelect) {
        sortSelect.addEventListener('change', applyFilters);
    }
}

/**
 * Apply Filters
 */
function applyFilters() {
    const productCards = Array.from(document.querySelectorAll('.product-card'));
    const selectedCategory = document.querySelector('input[name="category"]:checked')?.value || '';
    const minPrice = parseFloat(document.getElementById('min-price')?.value) || 0;
    const maxPrice = parseFloat(document.getElementById('max-price')?.value) || Infinity;
    const sortBy = document.getElementById('sort-select')?.value || 'newest';
    const searchQuery = document.getElementById('search-input')?.value.toLowerCase() || '';

    let visibleCards = [];

    // Filter
    productCards.forEach(card => {
        const price = parseFloat(card.dataset.price);
        const category = card.dataset.category || '';
        const productName = card.querySelector('.product-name').textContent.toLowerCase();

        const matchesCategory = !selectedCategory || category === selectedCategory;
        const matchesPrice = price >= minPrice && price <= maxPrice;
        const matchesSearch = !searchQuery || 
                             productName.includes(searchQuery) || 
                             category.toLowerCase().includes(searchQuery);

        if (matchesCategory && matchesPrice && matchesSearch) {
            card.style.display = '';
            visibleCards.push(card);
        } else {
            card.style.display = 'none';
        }
    });

    // Sort
    const sortedCards = sortProducts(visibleCards, sortBy);

    // Re-append in sorted order
    const productsGrid = document.getElementById('products-grid');
    sortedCards.forEach(card => {
        productsGrid.appendChild(card);
    });

    updateProductCount(visibleCards.length);
    showNoResults(visibleCards.length === 0);

    // Close mobile filter after apply
    if (window.innerWidth <= 768) {
        const filterSidebar = document.getElementById('filter-sidebar');
        const filterOverlay = document.getElementById('filter-overlay');
        
        if (filterSidebar) filterSidebar.classList.remove('active');
        if (filterOverlay) filterOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
}

/**
 * Sort Products
 */
function sortProducts(cards, sortBy) {
    return cards.sort((a, b) => {
        switch (sortBy) {
            case 'price-asc':
                return getPrice(a) - getPrice(b);
            case 'price-desc':
                return getPrice(b) - getPrice(a);
            case 'name-asc':
                return getName(a).localeCompare(getName(b));
            case 'name-desc':
                return getName(b).localeCompare(getName(a));
            case 'oldest':
                return getProductId(a) - getProductId(b);
            case 'newest':
            default:
                return getProductId(b) - getProductId(a);
        }
    });
}

function getPrice(card) {
    return parseFloat(card.dataset.price) || 0;
}

function getName(card) {
    return card.querySelector('.product-name')?.textContent || '';
}

function getProductId(card) {
    return parseInt(card.dataset.productId) || 0;
}

/**
 * Update Product Count
 */
function updateProductCount(count) {
    const resultsText = document.getElementById('results-text');
    const totalProducts = document.getElementById('total-products');

    if (resultsText) {
        resultsText.textContent = `Showing ${count} product${count !== 1 ? 's' : ''}`;
    }

    if (totalProducts && window.location.pathname.includes('/store/')) {
        totalProducts.textContent = `${count} Products`;
    }
}


function showNoResults(show) {
    let noResultsEl = document.querySelector('.no-products');
    const productsGrid = document.getElementById('products-grid');

    if (show) {
        if (!noResultsEl) {
            noResultsEl = document.createElement('div');
            noResultsEl.className = 'no-products';
            noResultsEl.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <h3>No Products Found</h3>
                <p>Try adjusting your filters or search terms.</p>
            `;
            productsGrid.appendChild(noResultsEl);
        }
        noResultsEl.style.display = 'block';
    } else {
        if (noResultsEl) {
            noResultsEl.style.display = 'none';
        }
    }
}


function initPagination() {
    // Add pagination logic if you have many products
    console.log('Pagination initialized');
}


function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}