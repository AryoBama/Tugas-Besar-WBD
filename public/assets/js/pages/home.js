
document.addEventListener('DOMContentLoaded', function() {
    hideLoadingSkeleton();
    initHeroSlider();
    initCategoryDropdown();
    initMobileFilter();
    initSortSelect();
    initPerPageSelect();

    initBatchFilter();

    loadCurrentSort();
    loadCurrentFilters();
    
});

// Hero Slider Auto-play
function initHeroSlider() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dots .dot');
    let currentSlide = 0;
    
    if (slides.length <= 1) return;
    
    function showSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }
    
    // Auto-play every 5 seconds
    setInterval(nextSlide, 5000);
    
    // Dot click
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });
}

// Category Dropdown Toggle
function initCategoryDropdown() {
    const categoryBtn = document.querySelector('.category-btn');
    const categoryDropdown = document.querySelector('.category-dropdown');
    
    if (!categoryBtn || !categoryDropdown) return;
    
    categoryBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isVisible = categoryDropdown.style.display === 'block';
        categoryDropdown.style.display = isVisible ? 'none' : 'block';
    });
    
    // Close on outside click
    document.addEventListener('click', () => {
        categoryDropdown.style.display = 'none';
    });
}

// Mobile Filter Sidebar
function initMobileFilter() {
    const filterToggleBtn = document.getElementById('filterToggleBtn');
    const filterPanel = document.getElementById('filterPanel');
    const filterBackdrop = document.getElementById('filterBackdrop');
    const filterCloseBtn = document.getElementById('filterCloseBtn');
    const resetBtn = document.getElementById('resetBtn');
    const filterActions = document.querySelector('.filter-actions');

    if (!filterToggleBtn || !filterPanel || !filterBackdrop) return;

    filterPanel.classList.remove('active');
    filterBackdrop.classList.remove('active');
    if (filterActions) filterActions.classList.remove('active');
    document.body.style.overflow = '';

    let startY = 0;
    let currentY = 0;
    let isDragging = false;

    // Open filter
    filterToggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        openFilter();
    });

    // Open function
    function openFilter() {
        filterPanel.classList.add('active');
        filterBackdrop.classList.add('active');
        if (filterActions) filterActions.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Close function
    function closeFilter() {
        filterPanel.classList.remove('active');
        filterBackdrop.classList.remove('active');
        if (filterActions) filterActions.classList.remove('active');
        document.body.style.overflow = '';
        filterPanel.style.transform = ''; 
    }

    filterToggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Opening filter panel');
        openFilter();
    });
    // Close button
    if (filterCloseBtn) {
        filterCloseBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Closing filter via close button');
            closeFilter();
        });
    }

    // Backdrop click
    filterBackdrop.addEventListener('click', closeFilter);
    
    filterPanel.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    // swipe down
    filterPanel.addEventListener('touchstart', function(e) {
        const target = e.target;
        // Hanya aktifkan swipe jika touch di header atau handle bar
        if (target.closest('.filter-header') || target === filterPanel) {
            startY = e.touches[0].clientY;
            isDragging = true;
        }
    }, { passive: true });

    filterPanel.addEventListener('touchmove', function(e) {
        if (!isDragging) return;
        
        currentY = e.touches[0].clientY;
        const diff = currentY - startY;
        
        // Hanya izinkan swipe ke bawah (positive diff)
        if (diff > 0) {
            e.preventDefault();
            filterPanel.style.transform = `translateY(${diff}px)`;
            
            // Fade backdrop based on swipe distance
            const opacity = Math.max(0, 1 - (diff / 300));
            filterBackdrop.style.opacity = opacity;
        }
    }, { passive: false });

    filterPanel.addEventListener('touchend', function(e) {
        if (!isDragging) return;
        
        const diff = currentY - startY;
        
        // Close jika swipe lebih dari 100px
        if (diff > 100) {
            closeFilter();
        } else {
            // Kembalikan ke posisi semula
            filterPanel.style.transform = '';
            filterBackdrop.style.opacity = '';
        }
        
        isDragging = false;
        startY = 0;
        currentY = 0;
    });

    // Reset filters
    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Resetting filters');
            document.querySelectorAll('.category-filter').forEach(cb => cb.checked = false);
            const minPrice = document.getElementById('minPrice');
            const maxPrice = document.getElementById('maxPrice');
            if (minPrice) minPrice.value = '';
            if (maxPrice) maxPrice.value = '';
            window.location.href = '/';
        });
    }

    // Auto close on window resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeFilter();
        }
    });
}

// Sort Select Handler
function initSortSelect() {
    const sortSelect = document.getElementById('sortSelect');
    const mobileSortSelect = document.getElementById('mobileSortSelect');
    
    function handleSort(e) {
        const value = e.target.value;
        const url = new URL(window.location.href);
        
        showLoadingSkeleton(); 
        if (value && value !== '') {
            url.searchParams.set('sort', value);
        } else {
            url.searchParams.delete('sort');
        }
        
        url.searchParams.set('page', '1');
        
        window.location.href = url.toString();
    }
    
    if (sortSelect) {
        sortSelect.addEventListener('change', handleSort); 
    }
    
    if (mobileSortSelect) {
        mobileSortSelect.addEventListener('change', handleSort);
    }
}
function loadCurrentSort() {
    const urlParams = new URLSearchParams(window.location.search);
    const currentSort = urlParams.get('sort');
    
    const sortSelect = document.getElementById('sortSelect');
    const mobileSortSelect = document.querySelector('mobileSortSelect');
    
    if (sortSelect) {
        sortSelect.value = currentSort;
    }
    
    if (mobileSortSelect) {
        mobileSortSelect.value = currentSort;
    }
}


function initBatchFilter() {
    const applyFilterBtn = document.getElementById('applyFilterBtn');
    const resetBtn = document.getElementById('resetBtn');
    
    if (!applyFilterBtn) return;
    
    applyFilterBtn.addEventListener('click', function() {
        const url = new URL(window.location.href);
        
        showLoadingSkeleton();
        const selectedCategories = document.querySelectorAll('input.category-filter:checked');
        const categoryIds = Array.from(selectedCategories).map(cb => cb.value);
        
        if (categoryIds.length > 0) {
            url.searchParams.set('categories', categoryIds.join(','));
        } else {
            url.searchParams.delete('categories');
        }
        
        const minPriceInput = document.getElementById('minPrice');
        const maxPriceInput = document.getElementById('maxPrice');
        
        const minPrice = minPriceInput ? minPriceInput.value.trim() : '';
        const maxPrice = maxPriceInput ? maxPriceInput.value.trim() : '';
        
        if (minPrice && minPrice !== '0') {
            url.searchParams.set('min_price', minPrice);
        } else {
            url.searchParams.delete('min_price');
        }
        
        if (maxPrice && maxPrice !== '0') {
            url.searchParams.set('max_price', maxPrice);
        } else {
            url.searchParams.delete('max_price');
        }
        
        
        url.searchParams.set('page', '1');
        
        window.location.href = url.toString();
    });
    
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            showLoadingSkeleton();
            window.location.href = '/';
        });
    }
}

function loadCurrentFilters() {
    const urlParams = new URLSearchParams(window.location.search);
    
    const categoriesParam = urlParams.get('categories');
    if (categoriesParam) {
        const categoryIds = categoriesParam.split(',');
        categoryIds.forEach(id => {
            const checkbox = document.querySelector(`input.category-filter[value="${id}"]`);
            if (checkbox) {
                checkbox.checked = true;
            }
        });
    }
    
    const minPrice = urlParams.get('min_price');
    const maxPrice = urlParams.get('max_price');
    
    const minPriceInput = document.getElementById('minPrice');
    const maxPriceInput = document.getElementById('maxPrice');
    
    if (minPriceInput && minPrice) {
        minPriceInput.value = minPrice;
    }
    
    if (maxPriceInput && maxPrice) {
        maxPriceInput.value = maxPrice;
    }
    

}

function initPerPageSelect() {
    const perPageSelect = document.getElementById('perPageSelect');
    
    if (!perPageSelect) return;
    
    perPageSelect.addEventListener('change', function(e) {
        showLoadingSkeleton();


        const url = new URL(window.location.href);
        url.searchParams.set('per_page', e.target.value);
        url.searchParams.set('page', '1'); 
        window.location.href = url.toString();
    });
}

function showLoadingSkeleton() {
    const skeleton = document.getElementById('skeletonLoader');
    const productsGrid = document.getElementById('productsGrid');
    
    if (skeleton && productsGrid) {
        skeleton.style.display = 'grid';
        productsGrid.style.display = 'none';
    }
}

function hideLoadingSkeleton() {
    const skeleton = document.getElementById('skeletonLoader');
    const productsGrid = document.getElementById('productsGrid');
    
    if (skeleton && productsGrid) {
        skeleton.style.display = 'none';
        productsGrid.style.display = 'grid';
    }
}