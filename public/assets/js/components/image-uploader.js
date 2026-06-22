/* global FileReader, Event */

class ImageUploader {
    constructor(wrapperId) {
        this.wrapper = document.getElementById(wrapperId);
        if (!this.wrapper) {
            console.error(`Uploader wrapper #${wrapperId} not found.`);
            return;
        }

        this.elements = {
            uploadArea: this.wrapper.querySelector('.uploader-upload-area'),
            fileInput: this.wrapper.querySelector('.uploader-file-input'),
            
            // Menggunakan class CSS Anda
            previewContainer: this.wrapper.querySelector('#image-preview-container'), 
            previewImage: this.wrapper.querySelector('#image-preview'),
            fileNameDisplay: this.wrapper.querySelector('#file-name-display'),
            
            viewBtn: this.wrapper.querySelector('.preview-overlay svg:first-child'),
            deleteBtn: this.wrapper.querySelector('.preview-overlay svg:last-child'),

            // Menggunakan class CSS Anda
            modal: this.wrapper.querySelector('.modal-overlay'), 
            modalImage: this.wrapper.querySelector('#modal-image'),
            modalClose: this.wrapper.querySelector('.modal-close')
        };
        // Cek jika ada elemen yang hilang (untuk debugging)
        for (let key in this.elements) {
            if (!this.elements[key]) {
                console.warn(`Uploader element "${key}" not found in #${wrapperId}`);
            }
        }

        // Bind 'this'
        this.handleUploadClick = this.handleUploadClick.bind(this);
        this.handleFileChange = this.handleFileChange.bind(this);
        this.handleDelete = this.handleDelete.bind(this);
        this.openModal = this.openModal.bind(this);
        this.closeModal = this.closeModal.bind(this);

        this.init();
    }

    init() {
        this.setInitialState();

        // Pasang event listeners (hanya jika elemen ada)
        if (this.elements.uploadArea) {
            this.elements.uploadArea.addEventListener('click', this.handleUploadClick);
        }
        if (this.elements.fileInput) {
            this.elements.fileInput.addEventListener('change', this.handleFileChange);
        }
        if (this.elements.deleteBtn) {
            this.elements.deleteBtn.addEventListener('click', this.handleDelete);
        }
        if (this.elements.viewBtn) {
            this.elements.viewBtn.addEventListener('click', this.openModal);
        }
        if (this.elements.modalClose) {
            this.elements.modalClose.addEventListener('click', this.closeModal);
        }
        if (this.elements.modal) {
            this.elements.modal.addEventListener('click', (e) => {
                if (e.target === this.elements.modal) this.closeModal();
            });
        }
    }

    setInitialState() {
        const initialSrc = this.elements.previewImage.getAttribute('src');
        if (initialSrc && initialSrc !== '#') {
            this.showPreview(initialSrc, "Gambar saat ini");
        } else {
            this.showUploadArea();
        }
    }

    handleUploadClick() {
        this.elements.fileInput.click();
    }

    handleFileChange(event) {
        const files = event.target.files;
        if (files && files.length > 0) {
            const file = files[0];
            const reader = new FileReader();
            
            reader.onload = (e) => {
                const imageUrl = e.target.result;
                this.elements.modalImage.src = imageUrl;
                this.showPreview(imageUrl, file.name);

                // this.elements.fileInput.dispatchEvent(new Event('change', { bubbles: true }));
            };
            reader.readAsDataURL(file);
        }
    }

    handleDelete(e) {
        e.stopPropagation();
        this.showUploadArea();
        this.elements.fileInput.dispatchEvent(new Event('change', { bubbles: true }));
    }

    showPreview(src, name) {
        this.elements.previewImage.src = src;
        this.elements.fileNameDisplay.textContent = name;
        this.elements.previewContainer.style.display = 'block'; // 'flex'
        this.elements.uploadArea.style.display = 'none';
    }

    showUploadArea() {
        this.elements.fileNameDisplay.textContent = '';
        this.elements.previewImage.src = '#';
        this.elements.modalImage.src = '#';
        this.elements.previewContainer.style.display = 'none';
        this.elements.uploadArea.style.display = 'block'; // 'flex'
        this.elements.fileInput.value = '';
    }

    openModal(e) {
        e.stopPropagation();
        this.elements.modal.style.display = 'flex'; // Gunakan flex untuk menengahkan
    }

    closeModal() {
        this.elements.modal.style.display = 'none';
    }
}

if (typeof window !== 'undefined') {
    window.ImageUploader = ImageUploader;
}