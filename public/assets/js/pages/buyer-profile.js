document.addEventListener('DOMContentLoaded', function() {
    // Modal elements
    const modalChangeName = document.getElementById('modalChangeName');
    const modalChangePassword = document.getElementById('modalChangePassword');
    
    const btnChangeName = document.getElementById('btnChangeName');
    const btnChangePassword = document.getElementById('btnChangePassword');
    
    const btnCancelName = document.getElementById('btnCancelName');
    const btnCancelPassword = document.getElementById('btnCancelPassword');
    
    // Form elements
    const formChangeName = document.getElementById('formChangeName');
    const formChangePassword = document.getElementById('formChangePassword');
    
    // Generate random avatar color
    function generateAvatarColor(name) {
        const colors = [
            '#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', 
            '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2',
            '#52BE80', '#F8B739', '#5DADE2', '#EC7063'
        ];
        
        let hash = 0;
        for (let i = 0; i < name.length; i++) {
            hash = name.charCodeAt(i) + ((hash << 5) - hash);
        }
        
        return colors[Math.abs(hash) % colors.length];
    }
    
    // Set avatar colors
    const userName = document.querySelector('.user-name').textContent.trim();
    const avatars = document.querySelectorAll('.profile-avatar, .profile-photo-large');
    const avatarColor = generateAvatarColor(userName);
    
    avatars.forEach(avatar => {
        avatar.style.backgroundColor = avatarColor;
    });
    
    // Show modal change name
    if (btnChangeName) {
        btnChangeName.addEventListener('click', function(e) {
            e.preventDefault();
            modalChangeName.classList.add('show');
        });
    }
    
    // Show modal change password
    if (btnChangePassword) {
        btnChangePassword.addEventListener('click', function(e) {
            e.preventDefault();
            modalChangePassword.classList.add('show');
        });
    }
    
    // Close modal change name
    if (btnCancelName) {
        btnCancelName.addEventListener('click', function() {
            modalChangeName.classList.remove('show');
        });
    }
    
    // Close modal change password
    if (btnCancelPassword) {
        btnCancelPassword.addEventListener('click', function() {
            modalChangePassword.classList.remove('show');
        });
    }
    
    // Close modal when clicking overlay
    [modalChangeName, modalChangePassword].forEach(modal => {
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('show');
                }
            });
        }
    });
    
    // Form validation and submission for name change
    if (formChangeName) {
        formChangeName.addEventListener('submit', function(e) {
            e.preventDefault();
            const nameInput = document.getElementById('newName');
            
            if (nameInput.value.trim().length < 3) {
                Toast.error('Nama Tidak Valid', 'Nama minimal 3 karakter');
                return;
            }

            // Show confirmation modal
            showConfirmationModal(
                'Ubah Nama?',
                'Apakah Anda yakin ingin mengubah nama Anda?',
                function() {
                    // On confirm - submit form
                    submitNameChange(formChangeName);
                }
            );
        });
        
        function submitNameChange(form) {
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            const nameInput = document.getElementById('newName');
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span> Memproses...';
            
            // Submit via AJAX
            const formData = new FormData();
            formData.append('name', nameInput.value.trim());

            ajax.post('/profile/update', formData)
                .then(data => {
                    if (data.status === 'success') {
                        // Close modal
                        modalChangeName.classList.remove('show');
                        
                        // Show success toast
                        Toast.success('Berhasil', data.message || 'Nama berhasil diperbarui');
                        
                        // Reload langsung untuk update semua (navbar, profile, dll)
                        setTimeout(() => {
                            window.location.reload();
                        }, 800);
                    } else {
                        Toast.error('Gagal', data.message || 'Gagal memperbarui nama');
                        
                        // Re-enable button
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Toast.error('Terjadi Kesalahan', error.message || 'Terjadi kesalahan saat memperbarui nama');
                    
                    // Re-enable button
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                });
        }
    }
    
    // Form validation for password change
    if (formChangePassword) {
        const newPasswordInput = document.getElementById('newPassword');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        const passwordRequirements = document.getElementById('passwordRequirementsModal');
        const passwordMatchError = document.getElementById('passwordMatchErrorModal');
        
        // Password validation functions
        function validatePassword(password) {
            return {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                symbol: /[!@#$%^&*(),.?":{}|<>]/.test(password)
            };
        }
        
        function isPasswordValid(password) {
            const validation = validatePassword(password);
            return validation.length && validation.uppercase && validation.lowercase && 
                   validation.number && validation.symbol;
        }
        
        function updatePasswordRequirements(password) {
            const validation = validatePassword(password);
            
            // Update each requirement item
            document.getElementById('req-length-modal').classList.toggle('valid', validation.length);
            document.getElementById('req-uppercase-modal').classList.toggle('valid', validation.uppercase);
            document.getElementById('req-lowercase-modal').classList.toggle('valid', validation.lowercase);
            document.getElementById('req-number-modal').classList.toggle('valid', validation.number);
            document.getElementById('req-symbol-modal').classList.toggle('valid', validation.symbol);
            
            // Update input state
            if (password.length > 0) {
                if (isPasswordValid(password)) {
                    newPasswordInput.classList.remove('error');
                    newPasswordInput.classList.add('success');
                } else {
                    newPasswordInput.classList.remove('success');
                    newPasswordInput.classList.add('error');
                }
            } else {
                newPasswordInput.classList.remove('error', 'success');
            }
        }
        
        function checkPasswordMatch() {
            const password = newPasswordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    passwordMatchError.style.display = 'none';
                    confirmPasswordInput.classList.remove('error');
                    confirmPasswordInput.classList.add('success');
                } else {
                    passwordMatchError.style.display = 'flex';
                    confirmPasswordInput.classList.remove('success');
                    confirmPasswordInput.classList.add('error');
                }
            } else {
                passwordMatchError.style.display = 'none';
                confirmPasswordInput.classList.remove('error', 'success');
            }
        }
        
        // Show requirements on focus
        newPasswordInput.addEventListener('focus', function() {
            passwordRequirements.style.display = 'block';
        });
        
        // Update requirements on input
        newPasswordInput.addEventListener('input', function() {
            updatePasswordRequirements(this.value);
            if (confirmPasswordInput.value.length > 0) {
                checkPasswordMatch();
            }
        });
        
        // Check password match on confirm input
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        confirmPasswordInput.addEventListener('blur', checkPasswordMatch);
        
        // Toggle password visibility
        document.querySelectorAll('.toggle-password-modal').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('.eye-icon');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.src = '/assets/images/visible.png';
                    icon.alt = 'Hide password';
                } else {
                    input.type = 'password';
                    icon.src = '/assets/images/eye.png';
                    icon.alt = 'Show password';
                }
            });
        });
        
        formChangePassword.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword');
            const newPassword = document.getElementById('newPassword');
            const confirmPassword = document.getElementById('confirmPassword');
            
            let hasError = false;
            
            // Validate current password
            if (currentPassword.value.trim() === '') {
                Toast.error('Password Lama Kosong', 'Harap isi password lama Anda');
                currentPassword.classList.add('error');
                hasError = true;
            }
            
            // Validate new password requirements
            if (!isPasswordValid(newPassword.value)) {
                Toast.error('Password Tidak Valid', 'Password baru harus memenuhi semua persyaratan');
                hasError = true;
                return;
            }
            
            // Validate password match
            if (newPassword.value !== confirmPassword.value) {
                Toast.error('Password Tidak Cocok', 'Password baru dan konfirmasi password tidak sama');
                hasError = true;
                return;
            }
            
            if (hasError) {
                return;
            }
            
            // Show confirmation modal
            showConfirmationModal(
                'Ubah Password?',
                'Apakah Anda yakin ingin mengubah password? Anda akan diminta login kembali setelah perubahan.',
                function() {
                    // On confirm - submit form
                    submitPasswordChange(formChangePassword);
                }
            );
        });
        
        function submitPasswordChange(form) {
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span> Memproses...';
            
            const formData = new FormData(form);
            
            // Use XMLHttpRequest to handle redirects properly
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/buyer/profile/update-password', true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.onload = function() {
                try {
                    // Check if response is HTML (starts with <!DOCTYPE or <html)
                    const responseText = xhr.responseText || '';
                    const isHtmlResponse = responseText.trim().startsWith('<!DOCTYPE') || 
                                         responseText.trim().startsWith('<html');
                    
                    if (xhr.status === 200) {
                        // If response is HTML, it means redirect happened (success)
                        if (isHtmlResponse) {
                            // Close modal first
                            modalChangePassword.classList.remove('show');
                            
                            Toast.success('Password Berhasil Diubah', 'Silakan login kembali dengan password baru');
                            setTimeout(() => {
                                window.location.href = '/login';
                            }, 1500);
                        } else {
                            // Try to parse as JSON (error case)
                            try {
                                const data = JSON.parse(responseText);
                                Toast.error('Gagal Mengubah Password', data.error || data.message || 'Password lama yang Anda masukkan salah');
                            } catch (e) {
                                // If can't parse as JSON and not HTML, show generic error
                                console.error('Parse error:', e);
                                Toast.error('Terjadi Kesalahan', 'Respons server tidak valid');
                            }
                            
                            // Re-enable button
                            submitBtn.disabled = false;
                            submitBtn.textContent = originalText;
                        }
                    } else {
                        // Error status codes (4xx, 5xx)
                        try {
                            const data = JSON.parse(responseText);
                            Toast.error('Gagal Mengubah Password', data.error || data.message || 'Terjadi kesalahan');
                        } catch (e) {
                            Toast.error('Gagal Mengubah Password', 'Terjadi kesalahan pada server');
                        }
                        
                        // Re-enable button
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }
                } catch (error) {
                    console.error('XHR onload error:', error);
                    Toast.error('Terjadi Kesalahan', 'Gagal memproses respons server');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            };
            
            xhr.onerror = function() {
                console.error('Error: Network error');
                Toast.error('Terjadi Kesalahan', 'Gagal mengubah password. Silakan coba lagi');
                
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            };
            
            xhr.send(formData);
        }
    }
    
    // Navigate to balance page (from sidebar payment item)
    const saldoItem = document.querySelector('.payment-item-clickable[data-page="balance"]');
    if (saldoItem) {
        saldoItem.addEventListener('click', function() {
            window.location.href = '/buyer/balance';
        });
    }
    
    // Navigate to orders page (from sidebar section item)
    const ordersItem = document.querySelector('.section-item-link[data-page="orders"]');
    if (ordersItem) {
        ordersItem.addEventListener('click', function() {
            window.location.href = '/orders';
        });
    }
    
    // Collapsible sidebar sections
    const sectionHeaders = document.querySelectorAll('.section-header');
    sectionHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const section = this.parentElement;
            section.classList.toggle('collapsed');
            
            const content = section.querySelector('.section-content');
            if (section.classList.contains('collapsed')) {
                content.style.display = 'none';
            } else {
                content.style.display = 'block';
            }
        });
    });
    
    // Tab Navigation System
    const tabItems = document.querySelectorAll('.tab-item');
    const profileMain = document.querySelector('.profile-main');
    const originalProfileContent = document.querySelector('.profile-main-content').cloneNode(true);
    
    // Tab content templates
    const tabContents = {
        'Biodata Diri': renderBiodataContent,
        'Daftar Alamat': renderAlamatContent,
        'Pembayaran': renderPembayaranContent,
        'Rekening Bank': renderRekeningContent,
        'Notifikasi': renderNotifikasiContent,
        'Mode Tampilan': renderModeContent,
        'Keamanan': renderKeamananContent
    };
    
    // Handle tab click
    tabItems.forEach(tab => {
        tab.addEventListener('click', function() {
            const tabName = this.textContent.trim();
            
            // Update active tab
            tabItems.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Render content (tanpa update URL)
            if (tabContents[tabName]) {
                tabContents[tabName]();
            }
        });
    });
    
    // Remove popstate handler since we're not using URL navigation anymore
    // window.addEventListener('popstate', ...) - REMOVED
    
    // Helper function to clear existing content
    function clearMainContent() {
        // Remove all possible content types
        const contentSelectors = ['.profile-main-content', '.address-container', '.coming-soon'];
        contentSelectors.forEach(selector => {
            const elements = profileMain.querySelectorAll(selector);
            elements.forEach(el => el.remove());
        });
    }
    
    // Render Daftar Alamat Content
    function renderAlamatContent() {
        // Clear existing content
        clearMainContent();
        
        const addressHTML = `
            <div class="address-container">
                <div class="address-header">
                    <div class="address-header-left">
                        <h2 class="address-title">Daftar Alamat</h2>
                        <p class="address-subtitle">Kelola alamat pengiriman belanjaan kamu</p>
                    </div>
                    <button class="btn-edit-address" id="btnEditAddress">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Ubah Alamat
                    </button>
                </div>
                
                <div class="address-card" id="addressCard">
                    <div class="address-loading">
                        <p>Memuat alamat...</p>
                    </div>
                </div>
            </div>
        `;
        
        profileMain.insertAdjacentHTML('beforeend', addressHTML);
        
        // Fetch user address
        fetchUserAddress();
        
        // Add event listener for edit button
        const btnEditAddress = document.getElementById('btnEditAddress');
        if (btnEditAddress) {
            btnEditAddress.addEventListener('click', openEditAddressModal);
        }
    }
    
    // Fetch user address from server
    function fetchUserAddress() {
        ajax.get('/buyer/profile/get-address')
            .then(data => {
                const addressCard = document.getElementById('addressCard');
                
                if (data.success && data.address) {
                    addressCard.innerHTML = `
                        <div class="address-item">
                            <div class="address-content">
                                <div class="address-label">Alamat Lengkap:</div>
                                <div class="address-text">${data.address}</div>
                            </div>
                        </div>
                    `;
                } else {
                    addressCard.innerHTML = `
                        <div class="address-empty-simple">
                            <p>Belum ada alamat tersimpan</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const addressCard = document.getElementById('addressCard');
                addressCard.innerHTML = `
                    <div class="address-error">
                        <p>Gagal memuat alamat. Silakan coba lagi.</p>
                    </div>
                `;
            });
    }
    
    // Open edit address modal
    function openEditAddressModal() {
        // Fetch current address first
        ajax.get('/buyer/profile/get-address')
            .then(data => {
                const currentAddress = data.success ? data.address : '';
                
                // Create modal
                const modalHTML = `
                    <div class="modal-overlay show" id="modalEditAddress">
                        <div class="modal-content modal-address">
                            <h3 class="modal-title">Ubah Alamat</h3>
                            <form id="formEditAddress">
                                <div class="form-group">
                                    <label for="addressInput">Alamat Lengkap</label>
                                    <textarea id="addressInput" name="address" class="form-input" 
                                              rows="5" required placeholder="Masukkan alamat lengkap Anda">${currentAddress}</textarea>
                                    <div class="form-hint">Contoh: Jl. Raya Bandung No. 123, RT 01/RW 05, Kelurahan ABC, Kecamatan XYZ, Kota Bandung, Jawa Barat 40123</div>
                                </div>
                                <div class="modal-actions">
                                    <button type="button" class="btn-secondary" id="btnCancelAddress">Batal</button>
                                    <button type="submit" class="btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                `;
                
                // Add modal to body
                document.body.insertAdjacentHTML('beforeend', modalHTML);
                
                // Add event listeners
                const modal = document.getElementById('modalEditAddress');
                const btnCancel = document.getElementById('btnCancelAddress');
                const formEdit = document.getElementById('formEditAddress');
                
                btnCancel.addEventListener('click', () => {
                    modal.remove();
                });
                
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
                
                formEdit.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const address = document.getElementById('addressInput').value.trim();
                    
                    if (!address) {
                        Toast.error('Alamat Kosong', 'Harap isi alamat terlebih dahulu');
                        return;
                    }
                    
                    // Show confirmation modal before saving
                    showConfirmationModal(
                        'Ubah Alamat?',
                        'Apakah Anda yakin ingin mengubah alamat pengiriman?',
                        function() {
                            // On confirm - save address
                            saveAddress(address, modal);
                        }
                    );
                });
            })
            .catch(error => {
                console.error('Error:', error);
                Toast.error('Terjadi Kesalahan', 'Gagal membuka form edit alamat');
            });
    }
    
    // Save address to server
    function saveAddress(address, modal) {
        const submitBtn = modal.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        // Disable button and show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner"></span> Menyimpan...';
        
        const formData = new FormData();
        formData.append('address', address);
        
        ajax.post('/buyer/profile/update-address', formData)
            .then(data => {
                if (data.success) {
                    // Close modal
                    modal.remove();
                    
                    // Show success toast
                    Toast.success('Berhasil', 'Alamat berhasil diperbarui');
                    
                    // Reload to update display
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    Toast.error('Gagal', data.message || 'Gagal memperbarui alamat');
                    
                    // Re-enable button
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Toast.error('Terjadi Kesalahan', error.message || 'Gagal menyimpan alamat');
                
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
    }
    
    // Placeholder functions for other tabs
    function renderBiodataContent() {
        // Clear existing content
        clearMainContent();
        
        // Restore original biodata content
        profileMain.appendChild(originalProfileContent.cloneNode(true));
        
        // Re-attach event listeners for biodata
        reattachBiodataListeners();
    }
    
    function reattachBiodataListeners() {
        // Re-attach modal listeners
        const btnChangeName = document.getElementById('btnChangeName');
        const btnChangePassword = document.getElementById('btnChangePassword');
        
        if (btnChangeName) {
            btnChangeName.addEventListener('click', function(e) {
                e.preventDefault();
                modalChangeName.classList.add('show');
            });
        }
        
        if (btnChangePassword) {
            btnChangePassword.addEventListener('click', function(e) {
                e.preventDefault();
                modalChangePassword.classList.add('show');
            });
        }
    }
    
    function renderPembayaranContent() {
        clearMainContent();
        profileMain.insertAdjacentHTML('beforeend', '<div class="coming-soon"><h2>Pembayaran</h2><p>Fitur dalam pengembangan</p></div>');
    }
    
    function renderRekeningContent() {
        clearMainContent();
        profileMain.insertAdjacentHTML('beforeend', '<div class="coming-soon"><h2>Rekening Bank</h2><p>Fitur dalam pengembangan</p></div>');
    }
    
    function renderNotifikasiContent() {
        clearMainContent();
        profileMain.insertAdjacentHTML('beforeend', '<div class="coming-soon"><h2>Notifikasi</h2><p>Fitur dalam pengembangan</p></div>');
    }
    
    function renderModeContent() {
        clearMainContent();
        profileMain.insertAdjacentHTML('beforeend', '<div class="coming-soon"><h2>Mode Tampilan</h2><p>Fitur dalam pengembangan</p></div>');
    }
    
    function renderKeamananContent() {
        clearMainContent();
        profileMain.insertAdjacentHTML('beforeend', '<div class="coming-soon"><h2>Keamanan</h2><p>Fitur dalam pengembangan</p></div>');
    }
    
    // Confirmation Modal Function
    function showConfirmationModal(title, message, onConfirm) {
        // Create modal HTML
        const modalHTML = `
            <div class="modal-overlay show" id="confirmationModal">
                <div class="modal-content modal-confirmation">
                    <h3 class="modal-title">${title}</h3>
                    <p class="confirmation-message">${message}</p>
                    <div class="modal-actions">
                        <button type="button" class="btn-secondary" id="btnCancelConfirm">Batal</button>
                        <button type="button" class="btn-primary" id="btnConfirm">Ya, Lanjutkan</button>
                    </div>
                </div>
            </div>
        `;
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        const modal = document.getElementById('confirmationModal');
        const btnCancel = document.getElementById('btnCancelConfirm');
        const btnConfirm = document.getElementById('btnConfirm');
        
        // Cancel button
        btnCancel.addEventListener('click', () => {
            modal.remove();
        });
        
        // Backdrop click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
            }
        });
        
        // Confirm button
        btnConfirm.addEventListener('click', () => {
            modal.remove();
            if (typeof onConfirm === 'function') {
                onConfirm();
            }
        });
    }
});
