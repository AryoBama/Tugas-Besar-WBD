/* global */

class Pagination {
    

    constructor(containerId, onStateChangeCallback) {
        this.container = document.getElementById(containerId);
        if (!this.container) {
            console.error(`Pagination container "#${containerId}" not found.`);
            return;
        }
        
        this.controls = this.container.querySelector('.pagination-controls');
        this.totalRowsSpan = this.container.querySelector('span');
        this.perPageSelect = this.container.querySelector('.per-page-select');
        
        this.onStateChange = onStateChangeCallback;
        
        this.currentPage = 1;
        this.currentLimit = this.perPageSelect ? parseInt(this.perPageSelect.value, 10) : 10;

        if (!this.controls || !this.totalRowsSpan || !this.perPageSelect) {
            console.error('Struktur HTML di dalam pagination container salah.');
            return;
        }

        this.initListeners();
    }


    initListeners() {
        this.controls.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-page');
            if (!btn || btn.disabled || btn.classList.contains('active')) {
                return;
            }
            e.preventDefault();

            const label = btn.textContent.trim();
            let newPage;

            if (label === '‹') newPage = this.currentPage - 1;
            else if (label === '›') newPage = this.currentPage + 1;
            else newPage = parseInt(btn.value, 10);

            if (newPage && newPage !== this.currentPage) {
                this.onStateChange({ page: newPage });
            }
        });

        this.perPageSelect.addEventListener('change', (e) => {
            const newLimit = parseInt(e.target.value, 10);
            
            this.onStateChange({ page: 1, limit: newLimit });
        });
    }


    update(pagination) {
        if (!pagination) {
            this.container.style.display = 'none';
            return;
        }

        this.currentPage = pagination.currentPage;
        this.currentLimit = pagination.perPage;

        this.controls.innerHTML = ''; 
        this.totalRowsSpan.textContent = `Total rows: ${pagination.total}`;

        this.perPageSelect.value = pagination.perPage;

        this.container.style.display = pagination.total > 0 ? 'flex' : 'none';
        if (pagination.totalPages <= 1) {
            this.controls.innerHTML = '';
            return;
        }

        this.controls.innerHTML += `<button class="btn-page" ${!pagination.has_prev ? 'disabled' : ''} data-page="${pagination.currentPage - 1}">‹</button>`;
        for (let i = pagination.start_page; i <= pagination.end_page; i++) {
            this.controls.innerHTML += `<button class="btn-page ${i == pagination.currentPage ? 'active' : ''}" style="font-size: 14px" value="${i}" data-page="${i}">${i}</button>`;
        }
        this.controls.innerHTML += `<button class="btn-page" ${!pagination.has_next ? 'disabled' : ''} data-page="${pagination.currentPage + 1}">›</button>`;
    }
}