
(function() {
    'use strict';

    // Configuration
    const DEBOUNCE_DELAY = 500; // milliseconds
    const MIN_SEARCH_LENGTH = 2;

    // State
    let debounceTimer = null;
    let lastSearchQuery = '';

    // Elements
    let searchInput = null;
    let searchForm = null;

    // Initialize
    document.addEventListener('DOMContentLoaded', init);

    function init() {
        searchInput = document.querySelector('.search-input');
        searchForm = document.querySelector('.search-box');

        if (!searchInput) {
            console.warn('Search input not found');
            return;
        }

        setupEventListeners();
        loadSearchHistory();
    }

    function setupEventListeners() {
        // Input event with debounce
        searchInput.addEventListener('input', handleSearchInput);

        // Form submit
        if (searchForm) {
            searchForm.addEventListener('submit', handleSearchSubmit);
        }

        // Clear search button (if exists)
        const clearBtn = document.querySelector('.search-clear-btn');
        if (clearBtn) {
            clearBtn.addEventListener('click', clearSearch);
        }

        // Show suggestions on focus
        searchInput.addEventListener('focus', showSearchSuggestions);
        
        // Hide suggestions on outside click
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-box')) {
                hideSearchSuggestions();
            }
        });
    }

    function handleSearchInput(e) {
        const query = e.target.value.trim();

        // Clear previous timer
        if (debounceTimer) {
            clearTimeout(debounceTimer);
        }

        // Show/hide clear button
        toggleClearButton(query.length > 0);

        // Skip if query too short
        if (query.length < MIN_SEARCH_LENGTH) {
            hideSearchSuggestions();
            return;
        }

        // Debounce search
        debounceTimer = setTimeout(() => {
            performSearch(query);
        }, DEBOUNCE_DELAY);
    }

    function handleSearchSubmit(e) {
        e.preventDefault();
        
        const query = searchInput.value.trim();
        
        if (query.length < MIN_SEARCH_LENGTH) {
            showNotification('Minimal 2 karakter untuk pencarian', 'warning');
            return;
        }

        // Save to history
        saveSearchHistory(query);

        // Ubah dari /products ke / (homepage)
        window.location.href = `/?q=${encodeURIComponent(query)}`;
    }

    function performSearch(query) {
        if (query === lastSearchQuery) {
            return; // Skip duplicate search
        }

        lastSearchQuery = query;

        console.log(`Searching for: "${query}"`);

        // Trigger custom event for other components
        const searchEvent = new CustomEvent('search:query', {
            detail: { query }
        });
        document.dispatchEvent(searchEvent);

        // Fetch search suggestions (AJAX)
        fetchSearchSuggestions(query);
    }

    function fetchSearchSuggestions(query) {
        showSearchLoading();
        const formData = new FormData();
        formData.append('q', query);
        ajax.get('/api/search/suggestions', formData)
            .then(data => {
                if (data.success) {
                    displaySearchSuggestions(data.suggestions);
                } else {
                    hideSearchSuggestions();
                }
            })
            .catch(error => {
                console.error('Search error:', error);
                hideSearchSuggestions();
            });
    }
function displaySearchSuggestions(suggestions) {
        let dropdown = document.querySelector('.search-suggestions');
        
        if (!dropdown) {
            dropdown = createSuggestionsDropdown();
        }

        if (suggestions.length === 0) {
            hideSearchSuggestions();
            return;
        }

        const html = suggestions.map(item => `
            <a href="/?q=${encodeURIComponent(item.text)}" 
               class="suggestion-item"
               data-type="${item.type}">
                <span class="suggestion-icon">${getSuggestionIcon(item.type)}</span>
                <span class="suggestion-text">${highlightQuery(item.text, lastSearchQuery)}</span>
                ${item.count ? `<span class="suggestion-count">${item.count}</span>` : ''}
            </a>
        `).join('');

        dropdown.innerHTML = html;
        dropdown.style.display = 'block';
    }

    function createSuggestionsDropdown() {
        const dropdown = document.createElement('div');
        dropdown.className = 'search-suggestions';
        
        const searchBox = document.querySelector('.search-box');
        searchBox.appendChild(dropdown);
        
        return dropdown;
    }

    function getSuggestionIcon(type) {
        const icons = {
            'product': '🔍',
            'category': '📂',
            'brand': '🏷️',
            'store': '🏪'
        };
        return icons[type] || '🔍';
    }

    function highlightQuery(text, query) {
        const regex = new RegExp(`(${escapeRegex(query)})`, 'gi');
        return text.replace(regex, '<strong>$1</strong>');
    }

    function escapeRegex(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function showSearchLoading() {
        let dropdown = document.querySelector('.search-suggestions');
        if (!dropdown) {
            dropdown = createSuggestionsDropdown();
        }
        dropdown.innerHTML = '<div class="suggestion-loading">Mencari...</div>';
        dropdown.style.display = 'block';
    }

    function showSearchSuggestions() {
        const dropdown = document.querySelector('.search-suggestions');
        if (dropdown && dropdown.innerHTML.trim() !== '') {
            dropdown.style.display = 'block';
        }
    }

    function hideSearchSuggestions() {
        const dropdown = document.querySelector('.search-suggestions');
        if (dropdown) {
            dropdown.style.display = 'none';
        }
    }

    function toggleClearButton(show) {
        let clearBtn = document.querySelector('.search-clear-btn');
        
        if (show && !clearBtn) {
            clearBtn = document.createElement('button');
            clearBtn.type = 'button';
            clearBtn.className = 'search-clear-btn';
            clearBtn.innerHTML = '✕';
            clearBtn.addEventListener('click', clearSearch);
            searchInput.parentElement.appendChild(clearBtn);
        } else if (!show && clearBtn) {
            clearBtn.remove();
        }
    }

    function clearSearch() {
        searchInput.value = '';
        searchInput.focus();
        hideSearchSuggestions();
        toggleClearButton(false);
        lastSearchQuery = '';
    }

    // Search History Management
    function saveSearchHistory(query) {
        let history = getSearchHistory();
        
        // Remove if exists
        history = history.filter(item => item !== query);
        
        // Add to beginning
        history.unshift(query);
        
        // Limit to 10 items
        history = history.slice(0, 10);
        
        localStorage.setItem('search_history', JSON.stringify(history));
    }

    function getSearchHistory() {
        try {
            return JSON.parse(localStorage.getItem('search_history') || '[]');
        } catch {
            return [];
        }
    }

    function loadSearchHistory() {
        // Could be used to show recent searches on focus
        const history = getSearchHistory();
        console.log('Search history:', history);
    }

    function showNotification(message, type = 'info') {
        // Simple notification (could be replaced with toast library)
        console.log(`[${type.toUpperCase()}] ${message}`);
    }

    // Public API
    window.SearchComponent = {
        clear: clearSearch,
        getHistory: getSearchHistory,
        search: performSearch
    };

})();