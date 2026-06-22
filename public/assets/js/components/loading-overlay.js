/**
 * Loading Overlay Component
 * Reusable full-screen loading overlay with spinner
 */

const LoadingOverlay = {
    overlay: null,
    
    /**
     * Initialize the loading overlay
     */
    init() {
        if (this.overlay) return; // Already initialized
        
        // Create overlay HTML
        const overlayHTML = `
            <div class="loading-overlay" id="loading-overlay">
                <div class="loading-content">
                    <div class="loading-spinner"></div>
                    <div class="loading-text" id="loading-text">Memproses...</div>
                    <div class="loading-subtext" id="loading-subtext">Mohon tunggu sebentar</div>
                </div>
            </div>
        `;
        
        // Add to body
        document.body.insertAdjacentHTML('beforeend', overlayHTML);
        
        // Get reference
        this.overlay = document.getElementById('loading-overlay');
        
        console.log('✅ Loading Overlay initialized');
    },
    
    /**
     * Show loading overlay
     * @param {string} text - Main loading text (optional)
     * @param {string} subtext - Subtext below spinner (optional)
     */
    show(text = 'Memproses...', subtext = 'Mohon tunggu sebentar') {
        if (!this.overlay) {
            this.init();
        }
        
        // Update text
        const textElement = document.getElementById('loading-text');
        const subtextElement = document.getElementById('loading-subtext');
        
        if (textElement) textElement.textContent = text;
        if (subtextElement) subtextElement.textContent = subtext;
        
        // Show overlay
        this.overlay.classList.add('active');
        document.body.classList.add('loading-active');
        
        console.log('🔄 Loading Overlay shown:', text);
    },
    
    /**
     * Hide loading overlay
     */
    hide() {
        if (!this.overlay) return;
        
        this.overlay.classList.remove('active');
        document.body.classList.remove('loading-active');
        
        console.log('✅ Loading Overlay hidden');
    },
    
    /**
     * Check if overlay is currently shown
     */
    isShown() {
        return this.overlay && this.overlay.classList.contains('active');
    }
};

// Auto-initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => LoadingOverlay.init());
} else {
    LoadingOverlay.init();
}

// Expose globally
window.LoadingOverlay = LoadingOverlay;
