
/* Toast */
document.addEventListener('DOMContentLoaded', () => {
const editModal = document.getElementById('editModal');
const displayAddress = document.getElementById('displayAddress');
const editForm = document.getElementById('editForm');
const editButton = document.querySelector('.btn-change'); // Tombol '✏️ Edit Informasi'
const closeModalButton = document.querySelector('.close-modal');

const inputAddress = document.getElementById('inputAddress');
const btnCheckout = document.querySelector('.btn-checkout');



function toggleShipping() {
    const details = document.getElementById('shippingDetails');
    const arrow = document.getElementById('arrow');
    
    if (details.style.display === 'none') {
        details.style.display = 'block';
        arrow.textContent = '▲';
    } else {
        details.style.display = 'none';
        arrow.textContent = '▼';
    }
}

// Handle payment method selection
document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
        this.classList.add('active');
        this.querySelector('input[type="radio"]').checked = true;
    });
});

    function openEditModal() {
        inputAddress.value = displayAddress.textContent;
        
        editModal.classList.add('active');
    }

    function closeEditModal() {
        editModal.classList.remove('active');
    }

    function updateDashboardUI(newAddress) {
        if (displayAddress) displayAddress.textContent = newAddress;
        
    }

    if (editButton) {
        editButton.addEventListener('click', openEditModal);
    }

    if (closeModalButton) {
        closeModalButton.addEventListener('click', closeEditModal);
    }

    editModal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });

    editForm.addEventListener('submit', async function(e) {
        e.preventDefault(); 
        
        const formData = new FormData(this); 
        
        // loader.show();

        try {
            const response = await ajax.post(this.action, formData);

            if (response.status === 'success') {
                
                const newAddress = formData.get('address');
                
                updateDashboardUI(newAddress);

                closeEditModal();

                // TODO: Ganti alert() dengan toast.js
                Toast.success('Success',' Alamat berhasil diperbarui!');
            
            } else {
                Toast.info('Information','Tidak ada data yang diubah.');

            }

        } catch (error) {
            console.error('Gagal memperbarui toko:', error);
            // TODO: Ganti alert() dengan toast.js
            Toast.error('Error', error);
        } finally {
            // loader.hide();
        }
    });

btnCheckout.addEventListener('click', async (e) => {
    e.preventDefault();

    const confirmed = await ConfirmationModal.confirm('Checkout', 'Yakin?');
    if (confirmed) {
        const form = e.target.closest('form');
        if (form) form.submit();
    }
});

    function openSaldoModal() {
        const overlay = document.getElementById('saldoModalOverlay');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSaldoModal() {
        const overlay = document.getElementById('saldoModalOverlay');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    function closeSaldoModalOnOverlay(event) {
        if (event.target === event.currentTarget) {
            closeSaldoModal();
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSaldoModal();
        }
    })

// const protectionCheckbox = document.getElementById('protection1');
const insuranceCheckbox = document.getElementById('insurance1');

function updateTotal() {
    let total = 1035000 + 29000; // Base price + shipping
    
    if (protectionCheckbox.checked) {
        total += 9450;
    }
    

    document.querySelector('.summary-total .summary-value').textContent = 
        'Rp' + total.toLocaleString('id-ID');
}
window.openSaldoModal = openSaldoModal;
window.closeSaldoModalOnOverlay = closeSaldoModalOnOverlay;
window.closeSaldoModal = closeSaldoModal;
// protectionCheckbox.addEventListener('change', updateTotal);
});