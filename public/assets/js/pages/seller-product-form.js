
document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. Ambil Elemen (HANYA yang diperlukan halaman ini) ---
    const sidebarItems = document.querySelectorAll('.sidebar-item');
    const productNameInput = document.getElementById('product-name-input');
    const nameCounter = document.querySelector('.char-counter');
    const cancelButton = document.querySelector('.cancel-btn');
    const backButton = document.querySelector('.back-button');
    const productForm = document.getElementById('product-form');
    const submitButton = document.getElementById('submit-product-btn');

    new ImageUploader('product-image-uploader'); 

    
    function checkFormValidity() {
        if (!productForm || !submitButton) return; 

        const isEditMode = (product !== null); 


        let isFormValid = true;
        const requiredFields = productForm.querySelectorAll('[required]');
        
        for (const input of requiredFields) {
            if (input.type === 'file') {
                if (!isEditMode && input.files.length === 0) { 
                    isFormValid = false;
                    break;
                }
            } else {
                if (input.value.trim() === '') {
                    isFormValid = false;
                    break;
                }
            }
        }

        const descriptionTextarea = document.querySelector('textarea[name="description"]');
        if (descriptionTextarea) {
            const descriptionContent = descriptionTextarea.value.trim();
            if (isFormValid && (descriptionContent === '' || descriptionContent === '<p><br></p>')) {
                isFormValid = false;
            }
        }

        submitButton.disabled = !isFormValid;
    }




    if (productForm && submitButton) {
        productForm.addEventListener('input', checkFormValidity);
        productForm.addEventListener('change', checkFormValidity);
        
        checkFormValidity(); 

        productForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            submitButton.disabled = true;

            const userConfirmed = await ConfirmationModal.confirm(
                'Konfirmasi Simpan', 
                'Apakah Anda yakin data yang dimasukkan sudah benar?'
            );

            if (userConfirmed) {
                submitButton.innerHTML = 'Menyimpan...';
                productForm.submit(); 
            } else {
                checkFormValidity();
            }
        });
    }

    if (sidebarItems.length > 0) {
        sidebarItems.forEach(clickedItem => {
            clickedItem.addEventListener('click', () => {
                sidebarItems.forEach(item => {
                    item.classList.remove('active');
                });
                clickedItem.classList.add('active');
            });
        });
    }

    if (productNameInput && nameCounter) {
        productNameInput.addEventListener('input', () => {
            const currentLength = productNameInput.value.length;
            const maxLength = productNameInput.getAttribute('maxlength');
            nameCounter.textContent = `${currentLength}/${maxLength}`;

            if (currentLength > (maxLength * 0.9)) {
                nameCounter.style.color = 'red';
            } else {
                nameCounter.style.color = '';
            }
        });
        
        productNameInput.dispatchEvent(new Event('input'));
    }
    
    if (cancelButton) {
        cancelButton.addEventListener('click', () => {
            window.location.href = '/seller/products';
        });
    }
    if (backButton) {
        backButton.addEventListener('click', () => {
            window.location.href = '/seller/products';
        });
    }
});