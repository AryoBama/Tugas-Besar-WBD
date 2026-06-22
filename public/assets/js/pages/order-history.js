
document.addEventListener('DOMContentLoaded', () => {

    const state = {
        page: 1,
        limit: 8,
        search: '',
        category_id: '',
        date: '',
        status: 'all' 
    };
    
    let isLoading = false;
    let searchTimeout = null;

    const elements = {
        searchInput: document.getElementById('searchInput'),
        categoryFilter: document.getElementById('categoryFilter'),
        dateInput: document.getElementById('dateInput'),
        statusFilters: document.getElementById('status-filters'),
        secondaryFilters: document.getElementById('secondary-filters'),
        resetFilterBtn: document.getElementById('resetFilter'),
        transactionListContainer: document.getElementById('transaction-list-container')
    };


    function handlePaginationChange(changes) {
        Object.assign(state, changes);
        fetchAndUpdateTransactions();
    }

    function attachAllToggleListeners() {
        const allToggleButtons = document.querySelectorAll('.toggle-products-btn');
        allToggleButtons.forEach(toggleBtn => {
            
            if (toggleBtn.dataset.listenerAttached === 'true') {
                return;
            }
            
            toggleBtn.addEventListener('click', () => {
                const targetId = toggleBtn.dataset.target; 
                
                const targetContainer = toggleBtn.closest('.modal-content').querySelector(targetId);
                
                if (targetContainer) {
                    toggleBtn.classList.toggle('is-open');
                    targetContainer.classList.toggle('is-open');
                }
            });
            
            toggleBtn.dataset.listenerAttached = 'true';
        });
    }


    const orderPagination = new Pagination(
        'product-pagination-container',
        handlePaginationChange
    );

    async function fetchAndUpdateTransactions() {
        if (isLoading) return;
        isLoading = true;
        // TODO: Tampilkan loader jika Anda punya
        // loader.show();

        try {
            // Buat URL dari state
            const params = new URLSearchParams();
            params.append('page', state.page);
            params.append('limit', state.limit);
            if (state.search) params.append('search', state.search);
            if (state.category_id) params.append('category_id', state.category_id);
            if (state.date) params.append('date', state.date);
            if (state.status) params.append('status', state.status);

            const url = `/orders?${params.toString()}`;
            const response = await ajax.get(url);

            if (elements.transactionListContainer) {
                elements.transactionListContainer.innerHTML = response.html;
            }
            attachAllToggleListeners();
            
            orderPagination.update(response.pagination);

            window.history.pushState({ path: url }, '', url);

        } catch (error) {
            console.error('Gagal memuat transaksi:', error);
            if (elements.transactionListContainer) {
                elements.transactionListContainer.innerHTML = '<p>Gagal memuat data. Coba lagi.</p>';
            }
            // Toast.error('Error', error.message);
        } finally {
            isLoading = false;
            // loader.hide();
        }
    }

    if (elements.statusFilters) {
        elements.statusFilters.addEventListener('click', (e) => {
            const chip = e.target.closest('.filter-chip');
            // Cek jika yg diklik BUKAN chip atau ITU tombol reset
            if (!chip || chip.id === 'resetFilter') return; 

            elements.statusFilters.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            
            state.status = chip.dataset.status;
            state.page = 1;

            if (state.status === 'ongoing') { 
                elements.secondaryFilters.classList.add('show');
            } else {
                elements.secondaryFilters.classList.remove('show');
                const activeSecondary = elements.secondaryFilters.querySelector('.filter-chip.active');
                if (activeSecondary) {
                    activeSecondary.classList.remove('active');
                }
            }
            
            fetchAndUpdateTransactions();
        });
    }

    if (elements.secondaryFilters) {
        elements.secondaryFilters.addEventListener('click', (e) => {
            const chip = e.target.closest('.filter-chip');
            if (!chip) return;

            if (chip.classList.contains('active')) {
                chip.classList.remove('active');
                state.status = 'all';
            } else {
                elements.secondaryFilters.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
                state.status = chip.dataset.status; // 'waiting_approval', 'approved', 'on_delivery'
            }
            
            state.page = 1;
            fetchAndUpdateTransactions();
        });
    }
    
    if (elements.searchInput) {
        elements.searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                state.search = elements.searchInput.value;
                state.page = 1;
                fetchAndUpdateTransactions();
            }, 500); // Debounce
        });
    }
    
    if (elements.categoryFilter) {
        elements.categoryFilter.addEventListener('change', () => {
            state.category_id = elements.categoryFilter.value;
            state.page = 1;
            fetchAndUpdateTransactions();
        });
    }

    if (elements.dateInput) {
        elements.dateInput.addEventListener('focus', function() { this.type = 'date'; });
        elements.dateInput.addEventListener('blur', function() { if (!this.value) this.type = 'text'; });
        elements.dateInput.addEventListener('change', () => {
            state.date = elements.dateInput.value;
            state.page = 1;
            fetchAndUpdateTransactions();
        });
    }

    if (elements.resetFilterBtn) {
        elements.resetFilterBtn.addEventListener('click', () => {
            // Reset UI
            elements.searchInput.value = '';
            elements.categoryFilter.selectedIndex = 0;
            elements.dateInput.value = '';
            elements.dateInput.type = 'text';
            elements.statusFilters.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
            elements.statusFilters.querySelector('[data-status="all"]').classList.add('active');
            elements.secondaryFilters.classList.remove('show');
            elements.secondaryFilters.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));

            // Reset State
            state.page = 1;
            state.search = '';
            state.category_id = '';
            state.date = '';
            state.status = 'all';
            
            // Panggil AJAX
            fetchAndUpdateTransactions();
        });
    }
    
    if (elements.transactionListContainer ) {
        elements.transactionListContainer.addEventListener('click', async (e) => {
            const confirmButton = e.target.closest('.btn-confirm-received');
            if (!confirmButton) return; 

            e.preventDefault();
            
            // Gunakan Modal Konfirmasi yang baru
            const userConfirmed = await ConfirmationModal.confirm(
                'Konfirmasi Pesanan', 
                'Apakah Anda yakin sudah menerima pesanan ini?'
            );

            if (!userConfirmed) return;

            const orderId = confirmButton.dataset.orderId;
            const formData = new FormData();
            formData.append('order_id', orderId);

            confirmButton.disabled = true;
            confirmButton.textContent = 'Memproses...';

            try {
                const response = await ajax.post('/order/confirm', formData);
                Toast.success('Sukses', response.message);
                fetchAndUpdateTransactions(); // Muat ulang
                
            } catch (error) {
                console.error('Gagal konfirmasi pesanan:', error);
                Toast.error('Error', error.message);
                confirmButton.disabled = false;
                confirmButton.textContent = 'Konfirmasi Pesanan';
            }
        });
    }


    window.showModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
            attachAllToggleListeners();
        }
    }

    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
    }

    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
    });

    window.copyToClipboard = function(text) {
        navigator.clipboard.writeText(text).then(() => {
            Toast.success('Sukses', 'Nomor resi berhasil disalin!');
        });
    }
});