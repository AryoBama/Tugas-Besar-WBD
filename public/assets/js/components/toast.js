/**
 * Toast Notification System
 * Modern and reusable toast component
 */

const Toast = (function() {
    const defaultOptions = {
        duration: 3000,
        closeButton: true
    };

    const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ⓘ'
    };

    /**
     * Initialize toast container if not exists
     */
    function ensureContainer() {
        if (!document.getElementById('toast-container')) {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        return document.getElementById('toast-container');
    }

    /**
     * Create toast element
     */
    function createToastElement(config) {
        const toast = document.createElement('div');
        toast.className = 'toast toast-' + config.type;
        toast.style.setProperty('--duration', config.duration + 'ms');

        // Icon
        const icon = document.createElement('div');
        icon.className = 'toast-icon';
        icon.textContent = icons[config.type] || 'ℹ';

        // Content
        const content = document.createElement('div');
        content.className = 'toast-content';

        const title = document.createElement('div');
        title.className = 'toast-title';
        title.textContent = config.title;
        content.appendChild(title);

        if (config.message) {
            const message = document.createElement('div');
            message.className = 'toast-message';
            message.textContent = config.message;
            content.appendChild(message);
        }

        // Close button
        const closeBtn = document.createElement('button');
        closeBtn.className = 'toast-close';
        closeBtn.innerHTML = '×';
        closeBtn.setAttribute('aria-label', 'Close notification');
        closeBtn.addEventListener('click', function() {
            remove(toast);
        });

        // Progress bar
        const progress = document.createElement('div');
        progress.className = 'toast-progress';

        toast.appendChild(icon);
        toast.appendChild(content);
        
        if (config.closeButton !== false) {
            toast.appendChild(closeBtn);
        }
        
        if (config.duration > 0) {
            toast.appendChild(progress);
        }

        return toast;
    }

    /**
     * Remove toast with animation
     */
    function remove(toastElement) {
        toastElement.classList.add('toast-remove');
        
        setTimeout(function() {
            if (toastElement.parentNode) {
                toastElement.remove();
            }
        }, 300);
    }

    /**
     * Show toast with custom options
     */
    function show(options) {
        options = options || {};
        const config = Object.assign({}, defaultOptions, options);
        
        if (!config.type || !config.title) {
            console.error('Toast requires type and title');
            return;
        }

        const container = ensureContainer();
        
        // Check if toast with same title already exists
        const existingToasts = container.querySelectorAll('.toast');
        for (let i = 0; i < existingToasts.length; i++) {
            const existingTitle = existingToasts[i].querySelector('.toast-title');
            if (existingTitle && existingTitle.textContent === config.title) {
                // Reset the existing toast animation
                const progressBar = existingToasts[i].querySelector('.toast-progress');
                if (progressBar) {
                    // Remove and re-add progress bar to restart animation
                    const newProgressBar = progressBar.cloneNode(true);
                    progressBar.parentNode.replaceChild(newProgressBar, progressBar);
                }
                
                // Clear existing timeout and set new one
                if (existingToasts[i]._timeoutId) {
                    clearTimeout(existingToasts[i]._timeoutId);
                }
                
                if (config.duration > 0) {
                    existingToasts[i]._timeoutId = setTimeout(function() {
                        remove(existingToasts[i]);
                    }, config.duration);
                }
                
                return existingToasts[i];
            }
        }
        
        // Create new toast if no existing one found
        const toast = createToastElement(config);
        container.appendChild(toast);

        // Auto remove after duration
        if (config.duration > 0) {
            toast._timeoutId = setTimeout(function() {
                remove(toast);
            }, config.duration);
        }

        return toast;
    }

    /**
     * Remove all toasts
     */
    function removeAll() {
        const container = document.getElementById('toast-container');
        if (container) {
            const toasts = container.querySelectorAll('.toast');
            toasts.forEach(function(toast) {
                toast.classList.add('toast-remove');
            });
            
            setTimeout(function() {
                toasts.forEach(function(toast) {
                    if (toast.parentNode) {
                        toast.remove();
                    }
                });
            }, 300);
        }
    }

    // Public API
    return {
        show: show,
        removeAll: removeAll,
        
        success: function(title, message, duration) {
            return show({
                type: 'success',
                title: title,
                message: message || '',
                duration: duration !== undefined ? duration : 3000
            });
        },
        
        error: function(title, message, duration) {
            return show({
                type: 'error',
                title: title,
                message: message || '',
                duration: duration !== undefined ? duration : 4000
            });
        },
        
        warning: function(title, message, duration) {
            return show({
                type: 'warning',
                title: title,
                message: message || '',
                duration: duration !== undefined ? duration : 3500
            });
        },
        
        info: function(title, message, duration) {
            return show({
                type: 'info',
                title: title,
                message: message || '',
                duration: duration !== undefined ? duration : 3000
            });
        },
        
        persistent: function(type, title, message) {
            return show({
                type: type,
                title: title,
                message: message || '',
                duration: 0,
                closeButton: true
            });
        }
    };
})();

// Make Toast available globally
if (typeof window !== 'undefined') {
    window.Toast = Toast;
}
