document.addEventListener('DOMContentLoaded', function() {
    const formEmail = document.getElementById('registerForm');
    const formFull = document.getElementById('registerFormFull');
    const emailInput = document.getElementById('email');
    const nameInput = document.getElementById('name');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const submitBtn = document.getElementById('submitBtn');
    const submitBtnFull = document.getElementById('submitBtnFull');
    
    const stepEmail = document.getElementById('stepEmail');
    const stepFull = document.getElementById('stepFull');
    const emailDisplayInput = document.getElementById('emailDisplay');
    const btnBack = document.getElementById('btnBack');
    const registerRight = document.querySelector('.register-right');
    
    const togglePasswordBtn = document.getElementById('togglePassword');
    const toggleConfirmPasswordBtn = document.getElementById('toggleConfirmPassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeIconConfirm = document.getElementById('eyeIconConfirm');
    
    const passwordRequirements = document.getElementById('passwordRequirements');
    const passwordMatchError = document.getElementById('passwordMatchError');
    
    const modalEmailExists = document.getElementById('modalEmailExists');
    const modalEmail = document.getElementById('modalEmail');
    const btnModalChange = document.getElementById('btnModalChange');
    const btnModalLogin = document.getElementById('btnModalLogin');
    
    // Role selection elements
    const roleInputs = document.querySelectorAll('input[name="role"]');
    const roleHiddenInput = document.getElementById('roleHidden');
    const formLayout = document.getElementById('formLayout');
    const buyerFields = document.getElementById('buyerFields');
    const storeFields = document.getElementById('storeFields');
    const storeNameInput = document.getElementById('storeName');
    const storeDescInput = document.getElementById('storeDescription');
    const storeAddressInput = document.getElementById('storeAddress');
    const addressInput = document.getElementById('address');
    
    let selectedRole = 'BUYER';
    
    // Get form example element
    const formExample = document.querySelector('.form-example p');
    const defaultExampleText = 'Contoh: email@Nimonspedia.com';
    
    // Disable button initially
    submitBtn.disabled = true;
    
    // Role selection handler
    roleInputs.forEach(input => {
        input.addEventListener('change', function() {
            selectedRole = this.value;
        });
    });
    
    // Email validation function
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Password validation function
    function validatePassword(password) {
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            symbol: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
        };
        
        return requirements;
    }
    
    // Check if all password requirements are met
    function isPasswordValid(password) {
        const reqs = validatePassword(password);
        return reqs.length && reqs.uppercase && reqs.lowercase && reqs.number && reqs.symbol;
    }
    
    // Update password requirements UI
    function updatePasswordRequirements(password) {
        const reqs = validatePassword(password);
        
        // Update each requirement item
        updateRequirementItem('req-length', reqs.length);
        updateRequirementItem('req-uppercase', reqs.uppercase);
        updateRequirementItem('req-lowercase', reqs.lowercase);
        updateRequirementItem('req-number', reqs.number);
        updateRequirementItem('req-symbol', reqs.symbol);
        
        // Update input border color
        if (password.length === 0) {
            passwordInput.classList.remove('error', 'success');
        } else if (isPasswordValid(password)) {
            passwordInput.classList.remove('error');
            passwordInput.classList.add('success');
        } else {
            passwordInput.classList.remove('success');
            passwordInput.classList.add('error');
        }
    }
    
    function updateRequirementItem(id, isValid) {
        const item = document.getElementById(id);
        if (isValid) {
            item.classList.add('valid');
            item.querySelector('.requirement-icon').textContent = '✓';
        } else {
            item.classList.remove('valid');
            item.querySelector('.requirement-icon').textContent = '✗';
        }
    }
    
    // Password input event listeners
    passwordInput.addEventListener('focus', function() {
        passwordRequirements.style.display = 'block';
    });
    
    passwordInput.addEventListener('input', function() {
        const password = passwordInput.value;
        updatePasswordRequirements(password);
        
        // Check confirm password match if it has value
        if (confirmPasswordInput.value) {
            checkPasswordMatch();
        }
    });
    
    passwordInput.addEventListener('blur', function() {
        // Keep visible if password is not empty
        if (!passwordInput.value) {
            passwordRequirements.style.display = 'none';
        }
    });
    
    // Confirm password validation
    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (confirmPassword.length === 0) {
            passwordMatchError.style.display = 'none';
            confirmPasswordInput.classList.remove('error', 'success');
            return true;
        }
        
        if (password === confirmPassword) {
            passwordMatchError.style.display = 'none';
            confirmPasswordInput.classList.remove('error');
            confirmPasswordInput.classList.add('success');
            return true;
        } else {
            passwordMatchError.style.display = 'flex';
            confirmPasswordInput.classList.remove('success');
            confirmPasswordInput.classList.add('error');
            return false;
        }
    }
    
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);
    confirmPasswordInput.addEventListener('blur', checkPasswordMatch);
    
    // Toggle password visibility - Kata Sandi
    togglePasswordBtn.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Ganti icon mata
        if (type === 'text') {
            eyeIcon.src = '/assets/images/visible.png';
            eyeIcon.alt = 'Hide password';
        } else {
            eyeIcon.src = '/assets/images/eye.png';
            eyeIcon.alt = 'Show password';
        }
    });
    
    // Toggle confirm password visibility - Konfirmasi Kata Sandi
    toggleConfirmPasswordBtn.addEventListener('click', function() {
        const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPasswordInput.setAttribute('type', type);
        
        // Ganti icon mata
        if (type === 'text') {
            eyeIconConfirm.src = '/assets/images/visible.png';
            eyeIconConfirm.alt = 'Hide password';
        } else {
            eyeIconConfirm.src = '/assets/images/eye.png';
            eyeIconConfirm.alt = 'Show password';
        }
    });
    
    // Validate email on input
    emailInput.addEventListener('input', function() {
        const email = emailInput.value.trim();
        
        // Clear error state
        emailInput.classList.remove('error');
        
        if (!email) {
            // Empty input
            formExample.textContent = defaultExampleText;
            formExample.style.color = '#6C6C6C';
            submitBtn.disabled = true;
        } else if (!isValidEmail(email)) {
            // Invalid format
            formExample.textContent = 'Format email salah';
            formExample.style.color = '#EE3425';
            emailInput.classList.add('error');
            submitBtn.disabled = true;
        } else {
            // Valid format
            formExample.textContent = defaultExampleText;
            formExample.style.color = '#6C6C6C';
            submitBtn.disabled = false;
        }
    });
    
    // Check if email passed from login page (AFTER listener is registered)
    const registerEmail = sessionStorage.getItem('registerEmail');
    if (registerEmail) {
        emailInput.value = registerEmail;
        // Trigger validation by dispatching input event
        emailInput.dispatchEvent(new Event('input', { bubbles: true }));
        // Clear from session
        sessionStorage.removeItem('registerEmail');
        // Focus on email input
        emailInput.focus();
    }
    
    // Function to check if email exists via AJAX
    function checkEmailExists(email, callback) {
        ajax.postJSON('/api/check-email', { email: email })
            .then(data => {
                callback(data.exists || false);
            })
            .catch(error => {
                console.error('Error checking email:', error);
                // If API fails, allow registration to proceed
                callback(false);
            });
    }
    
    // Show modal
    function showModal(email) {
        modalEmail.textContent = email;
        modalEmailExists.style.display = 'flex';
    }
    
    // Hide modal
    function hideModal() {
        modalEmailExists.style.display = 'none';
    }
    
    // Switch to full form
    function showFullForm(email) {
        stepEmail.style.display = 'none';
        stepFull.style.display = 'block';
        emailDisplayInput.value = email;
        
        // Expand container
        if (registerRight) {
            registerRight.classList.add('expanded');
        }
        
        // Set role in hidden field
        roleHiddenInput.value = selectedRole;
        
        // Show/hide fields based on role - always keep two column layout
        if (selectedRole === 'SELLER') {
            buyerFields.style.display = 'none';
            storeFields.style.display = 'block';
        } else {
            buyerFields.style.display = 'block';
            storeFields.style.display = 'none';
        }
        
        nameInput.focus();
    }
    
    // Back to email step
    function showEmailStep() {
        stepEmail.style.display = 'block';
        stepFull.style.display = 'none';
        
        // Shrink container back
        if (registerRight) {
            registerRight.classList.remove('expanded');
        }
        
        nameInput.value = '';
        passwordInput.value = '';
        if (addressInput) addressInput.value = '';
        storeNameInput.value = '';
        storeDescInput.value = '';
        storeAddressInput.value = '';
        buyerFields.style.display = 'block';
        storeFields.style.display = 'none';
        submitBtn.disabled = !isValidEmail(emailInput.value.trim());
        clearErrors();
        
        // Reset form example
        formExample.textContent = defaultExampleText;
        formExample.style.color = '#6C6C6C';
        emailInput.classList.remove('error');
        
        emailInput.focus();
    }
    
    // Back button
    btnBack.addEventListener('click', function() {
        showEmailStep();
    });
    
    // Modal actions
    btnModalChange.addEventListener('click', function() {
        hideModal();
        emailInput.focus();
    });
    
    btnModalLogin.addEventListener('click', function() {
        window.location.href = '/login';
    });
    
    // Close modal when clicking overlay
    modalEmailExists.addEventListener('click', function(e) {
        if (e.target === modalEmailExists) {
            hideModal();
        }
    });
    
    // Form submission for email step
    formEmail.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Step 1: Validate email
        const email = emailInput.value.trim();
        
        if (!email) {
            formExample.textContent = 'Email tidak boleh kosong';
            formExample.style.color = '#EE3425';
            emailInput.classList.add('error');
            return;
        }
        
        if (!isValidEmail(email)) {
            formExample.textContent = 'Format email salah';
            formExample.style.color = '#EE3425';
            emailInput.classList.add('error');
            return;
        }
        
        // Check if email already registered via API
        checkEmailExists(email, function(exists) {
            if (exists) {
                showModal(email);
                return;
            }
            
            // Email valid and not registered, proceed to full form
            showFullForm(email);
        });
    });
    
    // Form submission for full registration
    formFull.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Step 2: Validate full form
        const name = nameInput.value.trim();
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        let hasError = false;
        
        // Validate name
        if (!name) {
            showError(nameInput, 'Nama lengkap tidak boleh kosong');
            hasError = true;
        } else if (name.length < 3) {
            showError(nameInput, 'Minimum 3 karakter');
            hasError = true;
        }
        
        // Validate password
        if (!password) {
            showError(passwordInput, 'Kata sandi tidak boleh kosong');
            passwordRequirements.style.display = 'block';
            hasError = true;
        } else if (!isPasswordValid(password)) {
            showError(passwordInput, 'Kata sandi tidak memenuhi persyaratan');
            passwordRequirements.style.display = 'block';
            hasError = true;
        }
        
        // Validate confirm password
        if (!confirmPassword) {
            showError(confirmPasswordInput, 'Konfirmasi kata sandi tidak boleh kosong');
            hasError = true;
        } else if (password !== confirmPassword) {
            showError(confirmPasswordInput, 'Kata sandi tidak cocok');
            passwordMatchError.style.display = 'flex';
            hasError = true;
        }
        
        // Validate store fields if role is SELLER
        if (selectedRole === 'SELLER') {
            const storeName = storeNameInput.value.trim();
            const storeDesc = storeDescInput.value.trim();
            const storeAddress = storeAddressInput.value.trim(); // Optional
            
            if (!storeName) {
                showError(storeNameInput, 'Nama toko tidak boleh kosong');
                hasError = true;
            } else if (storeName.length < 3) {
                showError(storeNameInput, 'Nama toko minimal 3 karakter');
                hasError = true;
            }
            
            if (!storeDesc) {
                showError(storeDescInput, 'Deskripsi toko tidak boleh kosong');
                hasError = true;
            } else if (storeDesc.length < 10) {
                showError(storeDescInput, 'Deskripsi toko minimal 10 karakter');
                hasError = true;
            }
            
            // Alamat toko optional, tidak ada validasi wajib
        }
        
        if (hasError) {
            return;
        }
        
        // All valid, submit form
        formFull.submit();
    });
    
    // Show error message
    function showError(input, message) {
        const formGroup = input.closest('.form-group-email, .form-group-full');
        if (!formGroup) return;
        
        let errorDiv = formGroup.querySelector('.error-message');
        
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            formGroup.appendChild(errorDiv);
        }
        
        errorDiv.textContent = message;
        input.classList.add('error');
    }
    
    // Clear all errors
    function clearErrors() {
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    }
    
    // Clear error on input
    [emailInput, nameInput, passwordInput, confirmPasswordInput, addressInput, storeNameInput, storeDescInput, storeAddressInput].forEach(input => {
        if (input) {
            input.addEventListener('input', function() {
                const formGroup = this.closest('.form-group-email, .form-group-full');
                if (formGroup) {
                    const errorDiv = formGroup.querySelector('.error-message');
                    if (errorDiv) {
                        errorDiv.remove();
                    }
                }
                this.classList.remove('error');
            });
        }
    });
    
    // Character counter for store name (max 100 characters)
    if (storeNameInput) {
        const storeNameCounter = document.getElementById('storeNameCount');
        
        storeNameInput.addEventListener('input', function() {
            const currentLength = this.value.length;
            const charCurrent = storeNameCounter.querySelector('.char-current');
            
            if (charCurrent) {
                charCurrent.textContent = currentLength;
                
                // Show counter when user starts typing
                if (currentLength > 0) {
                    storeNameCounter.style.display = 'block';
                } else {
                    storeNameCounter.style.display = 'none';
                }
                
                // Change color when approaching limit
                if (currentLength >= 90) {
                    charCurrent.style.color = '#ff3b30';
                } else if (currentLength >= 70) {
                    charCurrent.style.color = '#ff9500';
                } else {
                    charCurrent.style.color = '#666';
                }
            }
        });
    }
    
    // Handle auth option buttons
    document.querySelectorAll('.auth-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Auth option clicked:', this.querySelector('span').textContent);
        });
    });
});
