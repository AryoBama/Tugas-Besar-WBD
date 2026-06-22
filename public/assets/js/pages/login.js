document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.login-form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('submitBtn');
    const emailGroup = document.querySelector('.email-group');
    const formExampleContainer = document.querySelector('.form-example');
    const passwordStep = document.querySelector('.password-step');
    const emailDisplay = document.getElementById('emailDisplay');
    const editEmailBtn = document.getElementById('editEmailBtn');
    const helpSection = document.getElementById('helpSection');
    const togglePasswordBtn = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    let isEmailStep = true;
    
    // Get form example element
    const formExample = document.querySelector('.form-example p');
    const defaultExampleText = 'Contoh: email@nimonspedia.com';
    
    // Modal elements
    const modalEmailNotFound = document.getElementById('modalEmailNotFound');
    const modalEmailNotFound_email = document.getElementById('modalEmailNotFound_email');
    const btnModalCancel = document.getElementById('btnModalCancel');
    const btnModalRegister = document.getElementById('btnModalRegister');
    
    // Load saved email on page load
    loadSavedEmail();
    
    // Function to load saved email from localStorage
    function loadSavedEmail() {
        const savedEmail = localStorage.getItem('lastLoginEmail');
        if (savedEmail) {
            emailInput.value = savedEmail;
        }
    }
    
    // Function to save email to localStorage
    function saveEmail(email) {
        localStorage.setItem('lastLoginEmail', email);
    }
    
    // Function to check if email exists
    function checkEmailExists(email, callback) {
        ajax.postJSON('/api/check-email', { email: email })
            .then(data => {
                callback(data.exists || false);
            })
            .catch(error => {
                console.error('Error checking email:', error);
                // If API fails, proceed to password step
                callback(true);
            });
    }
    
    // Show modal email not found
    function showModalEmailNotFound(email) {
        modalEmailNotFound_email.textContent = email;
        modalEmailNotFound.style.display = 'flex';
    }
    
    // Hide modal
    function hideModalEmailNotFound() {
        modalEmailNotFound.style.display = 'none';
    }
    
    // Modal button handlers
    btnModalCancel.addEventListener('click', function() {
        hideModalEmailNotFound();
        emailInput.focus();
    });
    
    btnModalRegister.addEventListener('click', function() {
        const email = emailInput.value.trim();
        // Save email to sessionStorage untuk dipassing ke register
        sessionStorage.setItem('registerEmail', email);
        // Redirect ke register
        window.location.href = '/register';
    });
    
    // Close modal when clicking overlay
    modalEmailNotFound.addEventListener('click', function(e) {
        if (e.target === modalEmailNotFound) {
            hideModalEmailNotFound();
        }
    });
    
    // Toggle password visibility
    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type');
            if (type === 'password') {
                passwordInput.setAttribute('type', 'text');
                eyeIcon.src = '/assets/images/visible.png';
                eyeIcon.alt = 'Hide password';
            } else {
                passwordInput.setAttribute('type', 'password');
                eyeIcon.src = '/assets/images/eye.png';
                eyeIcon.alt = 'Show password';
            }
        });
    }
    
    // Check if we're returning from a failed password attempt
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('error') === 'invalid_password') {
        const lastEmail = sessionStorage.getItem('lastEmail');
        if (lastEmail) {
            // Show password step immediately
            emailInput.value = lastEmail;
            showPasswordStep(lastEmail);
            showPasswordError('Kata sandi yang kamu masukkan salah');
            passwordInput.focus();
        }
    }
    
    // Basic email validation
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Switch to password step
    function showPasswordStep(email) {
        emailGroup.style.display = 'none';
        formExampleContainer.style.display = 'none';
        passwordStep.style.display = 'block';
        helpSection.style.display = 'none';
        emailDisplay.textContent = email;
        passwordInput.required = true;
        emailInput.required = false;
        submitBtn.textContent = 'Masuk';
        isEmailStep = false;
        
        // Save email to localStorage
        saveEmail(email);
    }

    // Back to email step
    function showEmailStep() {
        emailGroup.style.display = 'block';
        formExampleContainer.style.display = 'block';
        passwordStep.style.display = 'none';
        helpSection.style.display = 'block';
        passwordInput.value = '';
        passwordInput.required = false;
        emailInput.required = true;
        submitBtn.textContent = 'Selanjutnya';
        isEmailStep = true;
        
        // Reset form example text
        formExample.textContent = defaultExampleText;
        formExample.style.color = '#6C6C6C';
        emailInput.classList.remove('error');
        
        // Clear password errors
        clearPasswordErrors();
        
        emailInput.focus();
    }

    // Edit email button handler
    editEmailBtn.addEventListener('click', function() {
        showEmailStep();
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (isEmailStep) {
            const email = emailInput.value.trim();
            
            // Clear error state
            emailInput.classList.remove('error');
            
            // Validate email tidak kosong
            if (!email) {
                formExample.textContent = 'Email tidak boleh kosong';
                formExample.style.color = '#EE3425';
                emailInput.classList.add('error');
                return;
            }
            
            // Validate format email
            if (!isValidEmail(email)) {
                formExample.textContent = 'Format email salah';
                formExample.style.color = '#EE3425';
                emailInput.classList.add('error');
                return;
            }

            // Reset to default text if valid
            formExample.textContent = defaultExampleText;
            formExample.style.color = '#6C6C6C';

            // Check if email exists
            checkEmailExists(email, function(exists) {
                if (!exists) {
                    // Email belum terdaftar, show modal
                    showModalEmailNotFound(email);
                    return;
                }

                // Store email for potential failed password attempt
                sessionStorage.setItem('lastEmail', email);

                // Switch to password step
                showPasswordStep(email);
                
                // Focus on password input
                passwordInput.focus();
            });
        } else {
            // Password step - validate password
            if (passwordInput.value.trim().length < 1) {
                showPasswordError('Kata sandi tidak boleh kosong');
                return;
            }
            
            // Clear password error before submit
            clearPasswordErrors();
            form.submit();
        }
    });

    function showPasswordError(message) {
        const formGroup = passwordInput.closest('.form-group');
        let errorDiv = formGroup.querySelector('.error-message');
        
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            formGroup.appendChild(errorDiv);
        }
        
        errorDiv.textContent = message;
        passwordInput.classList.add('error');
    }

    function clearPasswordErrors() {
        const formGroup = passwordInput.closest('.form-group');
        const errorDiv = formGroup.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.remove();
        }
        passwordInput.classList.remove('error');
    }

    // Clear email error on input (restore default text)
    emailInput.addEventListener('input', function() {
        emailInput.classList.remove('error');
        formExample.textContent = defaultExampleText;
        formExample.style.color = '#6C6C6C';
    });

    // Clear password error on input
    passwordInput.addEventListener('input', function() {
        clearPasswordErrors();
    });

    // Handle auth option buttons
    document.querySelectorAll('.auth-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            // Add your auth option handling here
            console.log('Auth option clicked:', this.querySelector('span').textContent);
        });
    });
});
