
document.addEventListener('DOMContentLoaded', () => {


    const state = {
        isLoading: false,
        currentStatus: 'waiting_approval',
        searchQuery: '',
        page: 1,
        limit: 8,
        currentOrderId: null
    };
    
    let searchTimeout = null;


    const elements = {
        // Filter
        searchInput: document.getElementById('searchInput'),
        tabsHeader: document.getElementById('orderTabs'),
        
        // Konten
        tableContainer: document.getElementById('tableContainer'),
        paginationContainer: document.getElementById('paginationContainer'),
        
        // Modal Detail
        detailModal: document.getElementById('detailModal'),
        detailContent: document.getElementById('detailContent'),

        // Modal Reject
        rejectModal: document.getElementById('rejectModal'),
        rejectReasonInput: document.getElementById('rejectReason'),
        confirmRejectBtn: document.getElementById('confirmRejectBtn'),
        
        // Modal Delivery
        deliveryModal: document.getElementById('deliveryModal'),
        deliveryTimeInput: document.getElementById('deliveryTime'),
        confirmDeliveryBtn: document.getElementById('confirmDeliveryBtn'),
        
        // Tombol Tutup Modal
        closeModalButtons: document.querySelectorAll('.btn-close-modal'),
        modalOverlays: document.querySelectorAll('.modal'),

        // Lainnya
        toast: document.getElementById('toast'),
        loader: document.getElementById('loader-overlay')
    };

    function handlePaginationChange(changes) {
        Object.assign(state, changes); 
        
        fetchOrders();
    }

    async function fetchOrders() {
        if (state.isLoading) return;
        state.isLoading = true;
        showLoader(true);

        try {
            const params = new URLSearchParams();
            params.append('status', state.currentStatus);
            params.append('search', state.searchQuery);
            params.append('page', state.page);
            params.append('limit', state.limit);

            const url = `/seller/orders?${params.toString()}`;
            const response = await ajax.get(url);

            elements.tableContainer.innerHTML = response.html;
            productPagination.update(response.pagination);
            updateTabs(response.counts);

            window.history.pushState({ path: url }, '', url);

        } catch (error) {
            console.error('Gagal memuat pesanan:', error);
            elements.tableContainer.innerHTML = `<div class="empty-state" style="padding: 20px;"><h3>Gagal memuat data.</h3><p>${error.message}</p></div>`;
            Toast.error("Error", error.message || 'Gagal memuat data')
        } finally {
            state.isLoading = false;
            showLoader(false);
        }
    }

    async function showDetail(orderId) {
        // showLoader(true);
        try {
            // Asumsi endpoint baru untuk detail

            const response = await ajax.get(`/order/detail/${orderId}`); 

            elements.detailContent.innerHTML = response.html; 
            openModal(elements.detailModal);
        } catch (error) {
            Toast.error('Error', error.message || 'Gagal memuat detail.')
        } finally {
            // showLoader(false);
        }
    }

    const productPagination = new Pagination(
        'product-pagination-container',
        handlePaginationChange
    );

    if (elements.tabsHeader) {
        elements.tabsHeader.addEventListener('click', (e) => {
            const tab = e.target.closest('.tab');
            if (tab && !tab.classList.contains('active')) {
                elements.tabsHeader.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                state.currentStatus = tab.dataset.status;
                state.page = 1;
                fetchOrders();
            }
        });
    }


    if (elements.searchInput) {
        elements.searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                state.searchQuery = e.target.value;
                state.page = 1;
                fetchOrders();
            }, 500);
        });
    }


    if (elements.tableContainer) {
        elements.tableContainer.addEventListener('click', (e) => {
            const button = e.target.closest('button[data-order-id]');
            if (!button) return;

            e.preventDefault();
            const orderId = button.dataset.orderId;

            if (button.classList.contains('btn-detail')) {
                showDetail(orderId);
            }
            if (button.classList.contains('btn-approve')) {
                approveOrder(orderId, button);
            }
            if (button.classList.contains('btn-reject')) {
                openRejectModal(orderId);
            }
            if (button.classList.contains('btn-delivery')) {
                openDeliveryModal(orderId);
            }
        });
    }
    

    if (elements.confirmRejectBtn) {
        elements.confirmRejectBtn.addEventListener('click', confirmReject);
    }
    if (elements.confirmDeliveryBtn) {
        elements.confirmDeliveryBtn.addEventListener('click', confirmDelivery);
    }

    if (elements.paginationContainer) {
        elements.paginationContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.page-btn');
            if (!btn || btn.disabled || btn.classList.contains('active')) return;
            e.preventDefault();
            
            state.page = parseInt(btn.dataset.page, 10);
            fetchOrders();
        });
    }


    elements.closeModalButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const modal = e.target.closest('.modal');
            if (modal) closeModal(modal);
        });
    });
    elements.modalOverlays.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal);
            }
        });
    });


    async function approveOrder(orderId, button) {
        if (!confirm('Anda yakin ingin menyetujui pesanan ini?')) return;
        
        button.disabled = true;
        button.textContent = 'Memproses...';
        showLoader(true);

        const formData = new FormData();
        formData.append('order_id', orderId);

        try {
            const response = await ajax.post('/order/approve', formData);
            Toast.success('Success', response.message || 'Pesanan berhasil disetujui!')
            fetchOrders(); // Muat ulang data
        } catch (error) {
            Toast.error('Error', error.message || 'Gagal menyetujui pesanan.')

            button.disabled = false;
            button.textContent = 'Approve';
        } finally {
            showLoader(false);
        }
    }

    async function confirmReject() {
        const reason = elements.rejectReasonInput.value.trim();
        if (!reason) {
            alert('Alasan penolakan harus diisi!');
            return;
        }

        elements.confirmRejectBtn.disabled = true;
        showLoader(true);

        const formData = new FormData();
        formData.append('order_id', state.currentOrderId);
        formData.append('reject_reason', reason);

        try {
            const response = await ajax.post('/order/reject', formData);
            Toast.success("Success", response.message || 'Pesanan ditolak.')
            closeModal(elements.rejectModal);
            fetchOrders();
        } catch (error) {
            Toast.error("Error", error.message || 'Gagal menolak pesanan.')

        } finally {
            elements.confirmRejectBtn.disabled = false;
            showLoader(false);
        }
    }

    async function confirmDelivery() {
        const deliveryTime = elements.deliveryTimeInput.value;
        if (!deliveryTime) {
            Toast.error("Error", 'Estimasi waktu pengiriman harus diisi!');
            return;
        }
        
        elements.confirmDeliveryBtn.disabled = true;
        showLoader(true);

        const formData = new FormData();
        formData.append('order_id', state.currentOrderId);
        formData.append('delivery_time', deliveryTime);

        try {
            const response = await ajax.post('/order/delivery', formData);
            Toast.success("Success",response.message || 'Barang berhasil dikirim!')
            
            closeModal(elements.deliveryModal);
            fetchOrders();
        } catch (error) {
            Toast.error("Error", error.message || 'Gagal mengirim barang.')
        } finally {
            elements.confirmDeliveryBtn.disabled = false;
            showLoader(false);
        }
    }



    function openModal(modal) {
        if (modal) modal.classList.add('active');
    }
    
    function closeModal(modal) {
        if (modal) modal.classList.remove('active');
    }
    

    function openRejectModal(orderId) {
        console.log(orderId)
        state.currentOrderId = orderId;
        elements.rejectReasonInput.value = '';
        openModal(elements.rejectModal);
    }

    function openDeliveryModal(orderId) {
        state.currentOrderId = orderId;
        const today = new Date().toISOString().split('T')[0];
        elements.deliveryTimeInput.setAttribute('min', today);
        elements.deliveryTimeInput.value = '';
        openModal(elements.deliveryModal);
    }
    

    function updateTabs(counts) {
        if (!elements.tabsHeader || !counts) return;
        for (const [status, count] of Object.entries(counts)) {
            const badge = elements.tabsHeader.querySelector(`.tab[data-status="${status}"] .tab-badge`);
            if (badge) badge.textContent = count;
        }
    }

    
    function showLoader(show) {
        if (elements.loader) {
            elements.loader.style.display = show ? 'flex' : 'none';
        }
    }

    
});