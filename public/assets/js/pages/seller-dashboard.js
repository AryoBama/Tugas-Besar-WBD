/* global ajax, Intl, Quill, confirm, alert */ 

document.addEventListener('DOMContentLoaded', () => {
    
    const storeNameHeader = document.getElementById('storeName');
    const displayStoreName = document.getElementById('displayStoreName');
    const displayDescription = document.getElementById('displayDescription');

    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');
    const editButton = document.querySelector('.edit-btn');
    const closeModalButton = document.querySelector('.close-modal');

    const inputStoreName = document.getElementById('inputStoreName');
    const inputStoreDescription = document.getElementById('inputStoreDescription');
    
    const inputStoreLogo = document.getElementById('inputStoreLogo');
    const logoPreviewImg = document.getElementById('logoPreviewImg');
    const logoPreview = document.getElementById('logoPreview');
    const storeLogoImg = document.getElementById('storeLogoImg');
    const storeAvatarDisplay = document.getElementById('storeAvatarDisplay');

    if (inputStoreLogo) {
        inputStoreLogo.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi ukuran file (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB.');
                    this.value = '';
                    return;
                }

                // Validasi tipe file
                if (!file.type.startsWith('image/')) {
                    alert('File harus berupa gambar!');
                    this.value = '';
                    return;
                }

                // Preview image
                const reader = new FileReader();
                reader.onload = function(event) {
                    if (logoPreviewImg) {
                        logoPreviewImg.src = event.target.result;
                        logoPreviewImg.style.display = 'block';
                        logoPreviewImg.onerror = null;
                        
                        // Sembunyikan placeholder
                        const placeholder = logoPreview.querySelector('.logo-placeholder');
                        if (placeholder) {
                            placeholder.style.display = 'none';
                        }
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function openEditModal() {
        inputStoreName.value = displayStoreName ? displayStoreName.textContent : storeNameHeader.textContent;
        
        if (displayDescription) {
            inputStoreDescription.value = displayDescription.innerHTML.trim(); 
        }
        
        if (inputStoreLogo) {
            inputStoreLogo.value = '';
        }
        
        if (logoPreviewImg && storeLogoImg) {
            logoPreviewImg.src = storeLogoImg.src;
            if (storeLogoImg.src && !storeLogoImg.src.includes('data:image')) {
                logoPreviewImg.style.display = 'block';
                const placeholder = logoPreview.querySelector('.logo-placeholder');
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            }
        }
        
        editModal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent background scroll
    }

    function closeEditModal() {
        editModal.classList.remove('active');
        document.body.style.overflow = ''; // Restore scroll
    }

    function updateDashboardUI(newName, newDescription, newLogoUrl) {
        if (storeNameHeader) storeNameHeader.textContent = newName;
        if (displayStoreName) displayStoreName.textContent = newName;
        
        if (displayDescription && newDescription !== null) {
            displayDescription.innerHTML = newDescription; 
        }

        if (newLogoUrl && storeLogoImg) {
            storeLogoImg.src = '/' + newLogoUrl;
            storeLogoImg.style.display = 'block';
            storeLogoImg.onerror = null;
            
            if (storeAvatarDisplay) {
                const placeholder = storeAvatarDisplay.querySelector('.avatar-placeholder');
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            }
        }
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

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && editModal.classList.contains('active')) {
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
                const newName = formData.get('store_name');
                const newDesc = formData.get('store_description');
                const newLogoUrl = response.store_logo ? response.store_logo : storeLogoImg.src;
                
                updateDashboardUI(newName, newDesc, newLogoUrl);

                closeEditModal();

                // TODO: Ganti alert() dengan toast.js
            
            } else {

                // alert(response.message || 'Tidak ada data yang diubah.');
            }

        } catch (error) {
            // TODO: Ganti alert() dengan toast.js
            alert('Gagal memperbarui: ' + error.message);
        } finally {
            // loader.hide();
        }
    });

    // Format currency on page load
    const revenueElement = document.getElementById('totalRevenue');
    if (revenueElement) {
        const revenue = parseInt(revenueElement.textContent) || 0;
        revenueElement.textContent = formatCurrency(revenue);
    }

    // Helper function untuk format currency
    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID').format(amount);
    }
});