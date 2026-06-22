
(function() {
    'use strict';

    // State
    let activeFilters = {
        categories: [],
        priceMin: null,
        priceMax: null,
        rating: null,
        sort: null
    };

    // Elements
    let filterPanel = null;
    let resetBtn = null;
    let applyPriceBtn = null;
    let minPriceInput = null;
    let maxPriceInput = null;
    let categoryCheckboxes = [];
    let ratingRadios = [];
    let sortSelect = null;

    // Mobile
    let filterToggleBtn = null;
    let filterModal = null;
    let closeModalBtn = null;
    let applyModalBtn = null;

    // Initialize
    document.addEventListener('DOMContentLoaded', init);

    function init() {
        cacheElements();
        setupEventListeners();
        loadFiltersFromURL();
        updateFilterCount();
    }

    function cacheElements() {
        filterPanel = document.getElementById('filterPanel');
        resetBtn = document.getElementById('resetBtn');
        applyPriceBtn = document.getElementById('applyPriceBtn');
        minPriceInput = document.getElementById('minPrice');
        maxPriceInput = document.getElementById('maxPrice');
        
        categoryCheckboxes = Array.from(document.querySelectorAll('input[name="cat"]'));
        ratingRadios = Array.from(document.querySelectorAll('input[name="rating"]'));
        sortSelect = document.getElementById('sortSelect');

        // Mobile
        filterToggleBtn = document.getElementById('filterToggleBtn');
        filterModal = document.getElementById('filterModal');
        closeModalBtn = document.getElementById('closeModalBtn');
        applyModalBtn = document.getElementById('applyModalBtn');
    }

    function setupEventListeners() {
        // Reset button
        if (resetBtn) {
            resetBtn.addEventListener('click', resetAllFilters);
        }

        // Category checkboxes
        categoryCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', handleCategoryChange);
        });

        // Rating radios
        ratingRadios.forEach(radio => {
            radio.addEventListener('change', handleRatingChange);
        });

        // Price range
        if (applyPriceBtn) {
            applyPriceBtn.addEventListener('click', handlePriceApply);
        }

        // Sort dropdown
        if (sortSelect) {
            sortSelect.addEventListener('change', handleSortChange);
        }

        // Mobile sort
        const mobileSortSelect = document.getElementById('mobileSortSelect');
        if (mobileSortSelect) {
            mobileSortSelect.addEventListener('change', handleSortChange);
        }

        // Mobile filter modal
        if (filterToggleBtn) {
            filterToggleBtn.addEventListener('click', openFilterModal);
        }
        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', closeFilterModal);
        }
        if (applyModalBtn) {
            applyModalBtn.addEventListener('click', applyMobileFilters);
        }

        // Close modal on overlay click
        if (filterModal) {
            filterModal.querySelector('.filter-modal-overlay')?.addEventListener('click', closeFilterModal);
        }

        // Listen to URL changes (back/forward)
        window.addEventListener('popstate', loadFiltersFromURL);
    }

    function handleCategoryChange(e) {
        const categoryId = e.target.value;
        
        if (e.target.checked) {
            if (!activeFilters.categories.includes(categoryId)) {
                activeFilters.categories.push(categoryId);
            }
        } else {
            activeFilters.categories = activeFilters.categories.filter(id => id !== categoryId);
        }

        applyFilters();
    }

    function handleRatingChange(e) {
        activeFilters.rating = e.target.value;
        applyFilters();
    }

    function handlePriceApply() {
        const min = minPriceInput.value.trim();
        const max = maxPriceInput.value.trim();

        activeFilters.priceMin = min ? parseInt(min) : null;
        activeFilters.priceMax = max ? parseInt(max) : null;

        // Validation
        if (activeFilters.priceMin && activeFilters.priceMax) {
            if (activeFilters.priceMin > activeFilters.priceMax) {
                showNotification('Harga minimum tidak boleh lebih besar dari maksimum', 'error');
                return;
            }
        }

        applyFilters();
    }

    function handleSortChange(e) {
        activeFilters.sort = e.target.value;
        applyFilters();
    }

    function applyFilters() {
        showLoadingState();
        updateURL();
        fetchProducts();
        updateFilterCount();
    }

    function fetchProducts() {
        const params = buildURLParams();
        const url = `/api/products?${params}`;
        
        ajax.get(url)
            .then(data => {
                if (data.success) {
                    updateProductsGrid(data.products);
                    updatePagination(data.pagination);
                    updateResultCount(data.total);
                }
                hideLoadingState();
            })
            .catch(error => {
                console.error('Filter error:', error);
                hideLoadingState();
                showNotification('Gagal memuat produk', 'error');
            });
    }

    function buildURLParams() {
        const params = new URLSearchParams();

        if (activeFilters.categories.length > 0) {
            params.append('categories', activeFilters.categories.join(','));
        }

        if (activeFilters.priceMin) {
            params.append('price_min', activeFilters.priceMin);
        }

        if (activeFilters.priceMax) {
            params.append('price_max', activeFilters.priceMax);
        }

        if (activeFilters.rating) {
            params.append('rating', activeFilters.rating);
        }

        if (activeFilters.sort) {
            params.append('sort', activeFilters.sort);
        }

        // Get search query from URL
        const urlParams = new URLSearchParams(window.location.search);
        const searchQuery = urlParams.get('q');
        if (searchQuery) {
            params.append('q', searchQuery);
        }

        return params.toString();
    }

    function updateURL() {
        const params = buildURLParams();
        const newURL = params ? `${window.location.pathname}?${params}` : window.location.pathname;
        
        window.history.pushState({ filters: activeFilters }, '', newURL);
    }

    function loadFiltersFromURL() {
        const urlParams = new URLSearchParams(window.location.search);

        // Categories
        const categoriesParam = urlParams.get('categories');
        if (categoriesParam) {
            activeFilters.categories = categoriesParam.split(',');
            categoryCheckboxes.forEach(checkbox => {
                checkbox.checked = activeFilters.categories.includes(checkbox.value);
            });
        }

        // Price range
        const priceMin = urlParams.get('price_min');
        const priceMax = urlParams.get('price_max');
        if (priceMin) {
            activeFilters.priceMin = parseInt(priceMin);
            if (minPriceInput) minPriceInput.value = priceMin;
        }
        if (priceMax) {
            activeFilters.priceMax = parseInt(priceMax);
            if (maxPriceInput) maxPriceInput.value = priceMax;
        }

        // Rating
        const rating = urlParams.get('rating');
        if (rating) {
            activeFilters.rating = rating;
            ratingRadios.forEach(radio => {
                radio.checked = radio.value === rating;
            });
        }

        // Sort
        const sort = urlParams.get('sort');
        if (sort) {
            activeFilters.sort = sort;
            if (sortSelect) sortSelect.value = sort;
        }
    }

    function resetAllFilters() {
        // Clear state
        activeFilters = {
            categories: [],
            priceMin: null,
            priceMax: null,
            rating: null,
            sort: null
        };

        // Clear UI
        categoryCheckboxes.forEach(cb => cb.checked = false);
        ratingRadios.forEach(radio => radio.checked = false);
        if (minPriceInput) minPriceInput.value = '';
        if (maxPriceInput) maxPriceInput.value = '';
        if (sortSelect) sortSelect.value = '';

        applyFilters();
    }

    function updateProductsGrid(products) {
        const grid = document.getElementById('productsGrid');
        if (!grid) return;

        if (products.length === 0) {
            grid.innerHTML = `
                <div class="empty-results">
                    <div class="empty-icon">🔍</div>
                    <h3>Produk tidak ditemukan</h3>
                    <p>Coba kata kunci atau filter lain</p>
                </div>
            `;
            return;
        }

        const html = products.map(product => `
            <article class="product-item">
                <a href="/products/${product.product_id}" class="product-card-link">
                    <div class="product-img-container">
                        <img src="${product.image_url }" 
                             alt="${escapeHtml(product.product_name)}"
                             class="product-img">
                        ${product.discount ? `<span class="discount-tag">${product.discount}%</span>` : ''}
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">${escapeHtml(product.product_name)}</h3>
                        <div class="product-pricing">
                            <span class="product-price">Rp ${formatPrice(product.price)}</span>
                        </div>
                        <div class="product-extras">
                            ${product.rating ? `<span class="product-rating">★ ${product.rating}</span>` : ''}
                            <span class="product-sold">${formatSold(product.sold || 0)}</span>
                        </div>
                        <div class="product-merchant">
                            <span class="merchant-name">${escapeHtml(product.store_name || '')}</span>
                        </div>
                    </div>
                </a>
            </article>
        `).join('');

        grid.innerHTML = html;
    }

    function updatePagination(paginationData) {
        const paginationNav = document.getElementById('paginationNav');
        if (!paginationNav || !paginationData) return;

        // Update pagination HTML (simplified version)
        console.log('Pagination:', paginationData);
    }

    function updateResultCount(total) {
        const resultCount = document.getElementById('resultCount');
        if (resultCount) {
            resultCount.textContent = total;
        }
    }

    function updateFilterCount() {
        let count = 0;
        
        count += activeFilters.categories.length;
        if (activeFilters.priceMin || activeFilters.priceMax) count++;
        if (activeFilters.rating) count++;

        // Update mobile filter button badge
        if (filterToggleBtn && count > 0) {
            let badge = filterToggleBtn.querySelector('.filter-badge');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'filter-badge';
                filterToggleBtn.appendChild(badge);
            }
            badge.textContent = count;
        }
    }

    function showLoadingState() {
        const loader = document.getElementById('loadingIndicator');
        if (loader) loader.style.display = 'flex';
    }

    function hideLoadingState() {
        const loader = document.getElementById('loadingIndicator');
        if (loader) loader.style.display = 'none';
    }

    // Mobile Filter Modal
    function openFilterModal() {
        if (!filterModal) return;

        // Copy filters to modal
        const modalBody = filterModal.querySelector('.filter-modal-body');
        const filterPanelClone = filterPanel.cloneNode(true);
        modalBody.innerHTML = '';
        modalBody.appendChild(filterPanelClone);

        filterModal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeFilterModal() {
        if (!filterModal) return;
        filterModal.style.display = 'none';
        document.body.style.overflow = '';
    }

    function applyMobileFilters() {
        closeFilterModal();
        applyFilters();
    }

    // Helpers
    function formatPrice(price) {
        return new Intl.NumberFormat('id-ID').format(price);
    }

    function formatSold(count) {
        if (count >= 1000) return Math.floor(count/1000) + 'rb terjual';
        return count + ' terjual';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showNotification(message, type) {
        console.log(`[${type}] ${message}`);
    }

    // Public API
    window.FilterComponent = {
        apply: applyFilters,
        reset: resetAllFilters,
        getActive: () => activeFilters
    };

})();