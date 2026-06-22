(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        initPagination();
    });

    function initPagination() {
        const paginationNav = document.getElementById('paginationNav');
        
        if (!paginationNav) return;

        // Handle semua klik pada pagination links
        paginationNav.addEventListener('click', function(e) {
            const link = e.target.closest('.page-num, .page-prev, .page-next, .pagination-number, .pagination-btn');
            
            if (!link || link.classList.contains('disabled') || link.classList.contains('active')) {
                e.preventDefault();
                return;
            }
            showLoadingSkeleton();
            // Biarkan link href bekerja normal (sudah ada dari PHP)
            // Tidak perlu preventDefault karena href sudah benar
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

    // Scroll to top saat page load dari pagination
    if (window.location.search.includes('page=')) {
        const productsArea = document.querySelector('.products-area') || document.querySelector('.products-grid')||document.querySelector('#productsGrid');
        if (productsArea) {
            setTimeout(() => {
                const rect = productsArea.getBoundingClientRect();
                const scrollTop = window.pageYOffset + rect.top - 100;
                window.scrollTo({
                    top: scrollTop,
                    behavior: 'smooth'
                });
            }, 100);
        }
    }

})();