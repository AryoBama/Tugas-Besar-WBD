
const ajax = {

    /**
     * @param {string} url - URL
     * @returns {Promise<Object>}
     */
    get: function(url) {
        return new Promise((resolve, reject) => {
            
            const xhr = new XMLHttpRequest();
            xhr.open('GET', url, true);

            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        resolve(data);
                    } catch (e) {
                        console.error('AJAX GET Error: Invalid JSON received.', xhr.responseText);
                        reject(new Error('Respons server tidak valid (bukan JSON).'));
                    }
                } else {
                    let errorMessage = xhr.statusText;
                    try {
                        const errorData = JSON.parse(xhr.responseText);
                        errorMessage = errorData.message || errorMessage;
                    } catch (e) { }
                    
                    reject(new Error(errorMessage));
                }
            };

            xhr.onerror = function() {
                console.error('AJAX GET Error: Network error.');
                reject(new Error('Request jaringan gagal.'));
            };

            xhr.send();
        });
    },

    /**
     * @param {string} url
     * @param {FormData} formData 
     * @returns {Promise<Object>}
     */
    post: function(url, formData) {
        return new Promise((resolve, reject) => {
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', url, true);

            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');


            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        resolve(data);
                    } catch (e) {
                        console.error('AJAX POST Error: Invalid JSON received.', xhr.responseText);
                        reject(new Error('Respons server tidak valid (bukan JSON).'));
                    }
                } else {
                    let errorMessage = xhr.statusText;
                    try {
                        const errorData = JSON.parse(xhr.responseText);
                        errorMessage = errorData.message || errorMessage;
                    } catch (e) { }
                    
                    reject(new Error(errorMessage));
                }
            };

            xhr.onerror = function() {
                console.error('AJAX POST Error: Network error.');
                reject(new Error('Request jaringan gagal.'));
            };

            xhr.send(formData);
        });
    },

    /**
     * @param {string} url
     * @param {Object} jsonData - JavaScript object to be sent as JSON
     * @returns {Promise<Object>}
     */
    postJSON: function(url, jsonData) {
        return new Promise((resolve, reject) => {
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', url, true);

            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        resolve(data);
                    } catch (e) {
                        console.error('AJAX POST JSON Error: Invalid JSON received.', xhr.responseText);
                        reject(new Error('Respons server tidak valid (bukan JSON).'));
                    }
                } else {
                    let errorMessage = xhr.statusText;
                    try {
                        const errorData = JSON.parse(xhr.responseText);
                        errorMessage = errorData.message || errorMessage;
                    } catch (e) { }
                    
                    reject(new Error(errorMessage));
                }
            };

            xhr.onerror = function() {
                console.error('AJAX POST JSON Error: Network error.');
                reject(new Error('Request jaringan gagal.'));
            };

            xhr.send(JSON.stringify(jsonData));
        });
    }
};