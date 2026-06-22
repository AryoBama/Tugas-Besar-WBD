

document.addEventListener('DOMContentLoaded', () => {

    const state = {
        page: 1,
        search: '',
        category: '',
        status: 'aktif', // 'aktif' atau 'dihapus'
        sort: 'created_at_desc'
    };
    
    let isLoading = false;
    let searchTimeout = null;

    const elements = {
        addProductButtons: document.querySelectorAll('.btn-add'),
        
        // Tabs
        tabsHeader: document.querySelector('.product-tabs-header'),
        activeTabCount: document.querySelector('#activeProduct .count'),
        deletedTabCount: document.querySelector('#deleteProduct .count'),

        // Filter
        searchInput: document.querySelector('.search-input'),
        categoryDropdownBtn: document.getElementById('statusDropdown'),
        categoryDropdownMenu: document.getElementById('statusDropdownMenu'),
        selectedCategoryText: document.getElementById('selectedStatus'),
        categoryRadioContainer: document.querySelector('.dropdown-item.category'),
        clearCategoryBtn: document.querySelector('.clear-filters-btn'),
        
        // Elemen Sort Baru
        sortFilterBtn: document.getElementById('sortingDropdown'), 
        sortingRadioContainer: document.querySelector('.dropdown-item.sorting'),
        selectedSortingText: document.getElementById('selectedSorting'),
        sortFilterMenu: document.getElementById('sortingDropdownMenu'), 
        
        // Konten
        productTable: document.querySelector('.product-table'), // Menggunakan class
        productTableBody: document.getElementById('product-table-body'), // Menggunakan ID baru
        loadingState: document.querySelector('.loading-state'), 
        emptyState: document.querySelector('.empty-state'),
        paginationContainer: document.querySelector('.pagination'),
        paginationControls: document.querySelector('.pagination-controls'),
        totalRowsSpan: document.querySelector('.pagination > span')
    };


    async function fetchProducts() {
        if (isLoading) return;
        isLoading = true;
        toggleLoading(true);

        try {
            const params = new URLSearchParams();
            params.append('page', state.page);
            if (state.search) params.append('search', state.search);
            if (state.category) params.append('category', state.category);
            if (state.status) params.append('status', state.status);
            if (state.sort) params.append('sort', state.sort);

            const url = `/seller/products?${params.toString()}`;

            const response = await ajax.get(url);

            updateTable(response.products);
            updatePagination(response.pagination);
            updateTabs(response.counts);
            toggleEmptyState(response.pagination.total === 0);

            window.history.pushState({ path: url }, '', url);

        } catch (error) {
            console.error('Gagal memuat produk:', error);
            toggleEmptyState(true, 'Gagal memuat data. Coba lagi.');
            Toast.error('Error', error.message); // (Opsional)
        } finally {
            isLoading = false;
            toggleLoading(false);
        }
    }

    function toggleLoading(show) {
        if (elements.productTable) {
            if (show) {
                elements.productTable.classList.add('is-loading');
            } else {
                elements.productTable.classList.remove('is-loading');
            }
        }
    }

    
    function updateTable(products) {
        if (!elements.productTableBody) return;
        elements.productTableBody.innerHTML = ''; // Kosongkan
        
        products.forEach(product => {
            const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(product.price);
            
            const tr = document.createElement('tr');
            tr.id = `product-row-${product.product_id}`;
            // HTML ini sudah sesuai dengan struktur <tbody> Anda
            tr.innerHTML = `
                <td><input type="checkbox" data-product-id="${product.product_id}"></td>
                <td>
                    <div class="product-info">
                        <img src="/${escapeHTML(product.main_image_path)}" alt="Product" class="product-img">
                        <div>
                            <div class="product-name">${escapeHTML(product.product_name)}</div>
                            <div class="product-id">ID: ${product.product_id}</div>
                        </div>
                    </div>
                </td>
                <td class="text-center">--</td>
                <td class="text-center">${product.stock}</td>
                <td class="price">${formattedPrice}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit" title="Edit" data-product-id="${product.product_id}">
                            <svg width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12.3146 1.78116C12.0492 1.53346 11.6352 1.54059 11.3786 1.79729L6.51321 6.66279C6.38688 6.78913 6.3159 6.96048 6.3159 7.13916V9.0105C6.3159 9.38257 6.61751 9.68419 6.98957 9.68419H8.7361C8.91476 9.68419 9.08611 9.61321 9.21245 9.48687L14.2025 4.49662C14.3317 4.36743 14.4029 4.19131 14.3998 4.00864C14.3966 3.82597 14.3194 3.65241 14.1858 3.52775L12.3146 1.78116ZM7.66323 7.41821L11.871 3.21025L12.7568 4.03696L8.45706 8.33682H7.66323V7.41821ZM7.66282 1.59998C7.84884 1.59998 7.99965 1.75078 7.99965 1.93682V2.6105C7.99965 2.79653 7.84884 2.94734 7.66282 2.94734H3.62084C3.24879 2.94734 2.94718 3.24896 2.94718 3.62103V12.3789C2.94718 12.751 3.24879 13.0526 3.62084 13.0526H12.3785C12.7505 13.0526 13.0521 12.751 13.0521 12.3789V8.33682C13.0521 8.15078 13.2029 7.99998 13.3889 7.99998H14.0626C14.2486 7.99998 14.3994 8.15078 14.3994 8.33682V12.3789C14.3994 13.4951 13.4946 14.4 12.3785 14.4H3.62084C2.50468 14.4 1.59985 13.4951 1.59985 12.3789V3.62103C1.59985 2.50483 2.50468 1.59998 3.62084 1.59998H7.66282Z" fill-opacity="1"></path></svg>
                        </button>
                        <button class="btn-icon btn-delete" title="Hapus" data-product-id="${product.product_id}">
                            <svg viewBox="0 0 16 16" width="1em" height="1em"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 4H4v9a1 1 0 001 1h6a1 1 0 001-1V4zM3 3v10a2 2 0 002 2h6a2 2 0 002-2V3H3z"></path><path d="M2 3.5a.5.5 0 01.5-.5h11a.5.5 0 010 1h-11a.5.5 0 01-.5-.5zm4-2a.5.5 0 01.5-.5h3a.5.5 0 010 1h-3a.5.5 0 01-.5-.5zm0 5a.5.5 0 011 0v4a.5.5 0 01-1 0v-4zm3 0a.5.5 0 011 0v4a.5.5 0 01-1 0v-4z"></path></svg>
                        </button>
                    </div>
                </td>
            `;
            elements.productTableBody.appendChild(tr);
        });
    }

    function updatePagination(pagination) {
        if (!elements.paginationControls || !elements.totalRowsSpan) return;
        
        elements.paginationControls.innerHTML = ''; // Kosongkan
        elements.totalRowsSpan.textContent = `Total rows: ${pagination.total}`;
        elements.paginationContainer.style.display = pagination.total > 0 ? 'flex' : 'none';

        if (pagination.totalPages <= 1) return; 

        elements.paginationControls.innerHTML += `<button class="btn-page" ${!pagination.has_prev ? 'disabled' : ''} data-page="${pagination.currentPage - 1}">‹</button>`;
        for (let i = pagination.start_page; i <= pagination.end_page; i++) {
            elements.paginationControls.innerHTML += `<button class="btn-page ${i == pagination.currentPage ? 'active' : ''}" style="font-size: 14px" value="${i}" data-page="${i}">${i}</button>`;
        }
        elements.paginationControls.innerHTML += `<button class="btn-page" ${!pagination.has_next ? 'disabled' : ''} data-page="${pagination.currentPage + 1}">›</button>`;
    }


    function updateTabs(counts) {
        if (counts && elements.activeTabCount && counts.active !== undefined) {
            elements.activeTabCount.textContent = counts.active;
        }
        if (counts && elements.deletedTabCount && counts.deleted !== undefined) {
            elements.deletedTabCount.textContent = counts.deleted;
        }
    }

    function toggleEmptyState(show, message = 'Belum ada produk') {
        if (elements.emptyState) { 
            if (show) {
                elements.emptyState.style.display = 'block'; 
                elements.emptyState.querySelector('h3').textContent = message;
                if (elements.productTableBody) elements.productTableBody.style.display = 'none';
            } else {
                elements.emptyState.style.display = 'none';
                if (elements.productTableBody) elements.productTableBody.style.display = 'table-row-group';
            }
        }
    }


    elements.addProductButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            window.location.href = '/seller/products/create';
        });
    });

    if (elements.tabsHeader) {
        elements.tabsHeader.addEventListener('click', (e) => {
            const tab = e.target.closest('.product-tab');
            if (tab && !tab.classList.contains('active')) {
                elements.tabsHeader.querySelectorAll('.product-tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                state.status = (tab.id === 'deleteProduct') ? 'dihapus' : 'aktif';
                state.page = 1;
                fetchProducts();
            }
        });
    }

    if (elements.searchInput) {
        elements.searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                state.search = elements.searchInput.value;
                state.page = 1;
                fetchProducts();
            }, 500); 
        });
    }

    if (elements.categoryDropdownMenu) {
        elements.categoryRadioContainer.addEventListener('change', (e) => {
            if (e.target.name === 'status') { 
                const labelElement = document.querySelector(`label[for="${e.target.id}"]`);
                const label = labelElement ? labelElement.textContent.trim() : '-';
                
                state.category = e.target.value;
                state.page = 1;
                fetchProducts();
                
                elements.selectedCategoryText.textContent = label;
                elements.categoryDropdownMenu.classList.remove('show');
                elements.categoryDropdownBtn.classList.remove('active');
            }
        });
        
        

        elements.clearCategoryBtn.addEventListener('click', () => {
            elements.categoryRadioContainer.querySelectorAll('input[name="status"]:checked').forEach(radio => radio.checked = false);
            state.category = '';
            state.page = 1;
            fetchProducts();
            elements.selectedCategoryText.textContent = '-';
            elements.categoryDropdownMenu.classList.remove('show');
            elements.categoryDropdownBtn.classList.remove('active');
        });

        elements.categoryDropdownBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            elements.categoryDropdownMenu.classList.toggle('show'); // Asumsi 'show'
            elements.categoryDropdownBtn.classList.toggle('active');
        });
    }


    if (elements.sortFilterMenu) {
        elements.sortingRadioContainer.addEventListener('change', (e) => {
            console.log(2)
            if (e.target.name === 'sorting') { 
                const labelElement = document.querySelector(`label[for="${e.target.id}"]`);
                const label = labelElement ? labelElement.textContent.trim() : '-';
                
                state.sort = e.target.value;
                console.log(state.sort)
                state.page = 1;
                fetchProducts();
                
                elements.selectedSortingText.textContent = label;
                elements.sortFilterMenu.classList.remove('show');
                elements.sortFilterBtn.classList.remove('active');
            }
        });
        
        elements.sortFilterBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                elements.sortFilterMenu.classList.toggle('show'); // Asumsi 'show'
                elements.sortFilterBtn.classList.toggle('active');
        });
    }



    if (elements.paginationControls) {
        elements.paginationControls.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-page');
            if (!btn || btn.disabled || btn.classList.contains('active')) return;
            e.preventDefault();

            const label = btn.textContent.trim();
            let newPage;
            if (label === '‹') newPage = state.page - 1;
            else if (label === '›') newPage = state.page + 1;
            else newPage = parseInt(btn.value, 10);

            if (newPage !== state.page) {
                state.page = newPage;
                fetchProducts();
            }
        });
    }

    if (elements.productTableBody) {
        elements.productTableBody.addEventListener('click', async (e) => {
            const button = e.target.closest('.btn-icon');
            if (!button) return;

            e.preventDefault();
            const productId = button.dataset.productId;

            if (button.classList.contains('btn-edit')) {
                window.location.href = `/seller/products/edit/${productId}`;
            }

            if (button.classList.contains('btn-delete')) {
                const userConfirmed = await ConfirmationModal.confirm(
                    'Konfirmasi Hapus', 
                    'Apakah Anda yakin ingin menghapus produk?'
                );

                if (!userConfirmed) {
                        return;
                }

                const formData = new FormData();
                formData.append('product_id', productId);
                
                try {
                    const response = await ajax.post('/seller/products/delete', formData);
                    fetchProducts();
                    Toast.success('Berhasil', response.message);
                } catch (error) {
                    Toast.error('Gagal', error.message);
                }
            }
        });
    }

    function escapeHTML(str) {
        if (typeof str !== 'string') return '';
        return str.replace(/[&<>"']/g, m => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[m]));
    }
    
    document.addEventListener('click', (e) => {
        if (elements.categoryDropdownMenu && !elements.categoryDropdownMenu.contains(e.target) && !elements.categoryDropdownBtn.contains(e.target)) {
            elements.categoryDropdownMenu.classList.remove('show');
            elements.categoryDropdownBtn.classList.remove('active');
        }
    });

});