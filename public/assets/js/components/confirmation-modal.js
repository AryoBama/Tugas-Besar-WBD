
const ConfirmationModal = (function() {
    
    let currentModal = null;
    let resolvePromise = null;

    function createModalHTML(title, message, confirmText = 'Ya', cancelText = 'Batal') {
        // Menggunakan class 'conf-modal-'
        return `
            <div class="conf-modal-overlay" id="global-conf-modal-overlay">
                <div class="conf-modal-content" role="dialog" aria-modal="true" aria-labelledby="conf-modal-title">
                    <div class="conf-modal-header">
                        <h3 class="conf-modal-title" id="conf-modal-title">${escapeHTML(title)}</h3>
                        <button class="conf-modal-close" id="global-conf-modal-close-btn" aria-label="Tutup modal">&times;</button>
                    </div>
                    <div class="conf-modal-body">
                        <p>${escapeHTML(message)}</p>
                    </div>
                    <div class="conf-modal-footer">
                        <button class="btn btn-outline" id="global-conf-modal-cancel-btn">${escapeHTML(cancelText)}</button>
                        <button class="btn btn-danger" id="global-conf-modal-confirm-btn">${escapeHTML(confirmText)}</button>
                    </div>
                </div>
            </div>
        `;
    }

    function remove() {
        if (!currentModal) return;
        currentModal.classList.remove('show');
        setTimeout(() => {
            if (currentModal) {
                currentModal.remove();
                currentModal = null;
            }
        }, 300); 
    }

    function onConfirm() {
        if (resolvePromise) resolvePromise(true);
        remove();
    }

    function onCancel() {
        if (resolvePromise) resolvePromise(false);
        remove();
    }

    function escapeHTML(str) {
        return str.replace(/[&<>"']/g, m => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[m]));
    }

    return {
        confirm: function(title, message) {
            if (currentModal) remove();

            const modalHTML = createModalHTML(title, message);
            document.body.insertAdjacentHTML('beforeend', modalHTML);

            // Ambil elemen-elemen baru dengan ID unik
            currentModal = document.getElementById('global-conf-modal-overlay');
            const confirmBtn = document.getElementById('global-conf-modal-confirm-btn');
            const cancelBtn = document.getElementById('global-conf-modal-cancel-btn');
            const closeBtn = document.getElementById('global-conf-modal-close-btn');

            setTimeout(() => currentModal.classList.add('show'), 10);

            return new Promise((resolve) => {
                resolvePromise = resolve; 
                confirmBtn.addEventListener('click', onConfirm);
                cancelBtn.addEventListener('click', onCancel);
                closeBtn.addEventListener('click', onCancel);
                currentModal.addEventListener('click', (e) => {
                    if (e.target === currentModal) onCancel();
                });
            });
        }
    };

})();

// Buat 'ConfirmationModal' tersedia secara global
if (typeof window !== 'undefined') {
    window.ConfirmationModal = ConfirmationModal;
}