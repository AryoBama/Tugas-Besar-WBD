<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sekarang | Nimonspedia</title>
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/components/toast.css">
    <link rel="stylesheet" href="/assets/css/pages/register.css">
</head>
<body>
    <a href="/" class="register-logo">Nimonspedia</a>
    <div class="register-container">
        <div class="register-left">
            <div class="register-illustration">
                <img src="/assets/images/default_produk.jpg" alt="Register Illustration">
            </div>
            <div class="register-tagline">
                <h2>Jual Beli Mudah Hanya di Nimonspedia</h2>
                <p>Gabung dan rasakan kemudahan bertransaksi di Nimonspedia</p>
            </div>
        </div>

        <div class="register-right">
            <!-- Step 1: Email Only -->
            <div class="step-email" id="stepEmail">
                <div class="register-header">
                    <h1 class="register-title">Daftar Sekarang</h1>
                    <p class="register-subtitle">Sudah punya akun Nimonspedia? <a href="/login">Masuk</a></p>
                </div>

                <div class="auth-options">
                    <button class="auth-button" type="button">
                        <img src="/assets/images/google.svg" alt="Google" onerror="this.style.display='none'">
                        <span>Google</span>
                    </button>
                </div>

                <div class="auth-separator">
                    <span class="auth-separator-text">atau</span>
                </div>

                <form action="/register" method="POST" class="register-form" id="registerForm" autocomplete="on">
                    <div class="form-group-email">
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder=" " autocomplete="email">
                        <label for="email" class="form-label">Email</label>
                        <div class="form-example">
                            <p>Contoh: email@Nimonspedia.com</p>
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="role-selection">
                        <label class="role-label">Daftar sebagai:</label>
                        <div class="role-options">
                            <label class="role-option">
                                <input type="radio" name="role" value="BUYER" checked>
                                <span>Buyer</span>
                            </label>
                            <label class="role-option">
                                <input type="radio" name="role" value="SELLER">
                                <span>Seller</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-register" id="submitBtn">Selanjutnya</button>
                </form>

                <div class="register-footer">
                    <p>Dengan mendaftar, saya menyetujui <a href="#" style="color: #00AA5B;">Syarat & Ketentuan</a> serta <a href="#" style="color: #00AA5B;">Kebijakan Privasi Nimonspedia.</a></p>
                </div>
            </div>
            
            <!-- Step 2: Full Registration Form -->
            <div class="step-full" id="stepFull" style="display: none;">
                <div class="register-header">
                    <button type="button" class="btn-back" id="btnBack">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <h1 class="register-title">Daftar dengan E-mail</h1>
                </div>

                <form action="/register" method="POST" class="register-form-full" id="registerFormFull" autocomplete="off">
                    <!-- Hidden Role Field -->
                    <input type="hidden" id="roleHidden" name="role" value="BUYER">
                    
                    <!-- Two Column Layout -->
                    <div id="formLayout">
                        <div class="form-column-left">
                            <!-- Email Display (Read-only) -->
                            <div class="form-group-full">
                                <input type="text" id="emailDisplay" name="email" class="form-control" 
                                       placeholder=" " readonly style="background-color: #ffffffff;">
                                <label for="emailDisplay" class="form-label display-step">Email</label>
                            </div>

                            <!-- Nama Lengkap -->
                            <div class="form-group-full">
                                <input type="text" id="name" name="name" class="form-control" 
                                       placeholder=" " autocomplete="name">
                                <label for="name" class="form-label">Nama Lengkap</label>
                            </div>

                            <!-- Password -->
                            <div class="form-group-full password-group">
                                <input type="password" id="password" name="password" class="form-control" 
                                       placeholder=" " autocomplete="off">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <button type="button" class="toggle-password" id="togglePassword">
                                    <img src="/assets/images/eye.png" alt="Show password" class="eye-icon" id="eyeIcon">
                                </button>
                                <div class="password-requirements" id="passwordRequirements" style="display: none;">
                                    <p class="requirement-title">Password harus memenuhi:</p>
                                    <ul class="requirement-list">
                                        <li id="req-length" class="requirement-item">
                                            <span class="requirement-icon">✗</span>
                                            <span>Minimal 8 karakter</span>
                                        </li>
                                        <li id="req-uppercase" class="requirement-item">
                                            <span class="requirement-icon">✗</span>
                                            <span>Minimal 1 huruf besar (A-Z)</span>
                                        </li>
                                        <li id="req-lowercase" class="requirement-item">
                                            <span class="requirement-icon">✗</span>
                                            <span>Minimal 1 huruf kecil (a-z)</span>
                                        </li>
                                        <li id="req-number" class="requirement-item">
                                            <span class="requirement-icon">✗</span>
                                            <span>Minimal 1 angka (0-9)</span>
                                        </li>
                                        <li id="req-symbol" class="requirement-item">
                                            <span class="requirement-icon">✗</span>
                                            <span>Minimal 1 simbol (!@#$%^&*)</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-group-full password-group">
                                <input type="password" id="confirmPassword" name="confirm_password" class="form-control" 
                                       placeholder=" " autocomplete="off">
                                <label for="confirmPassword" class="form-label">Konfirmasi Kata Sandi</label>
                                <button type="button" class="toggle-password" id="toggleConfirmPassword">
                                    <img src="/assets/images/eye.png" alt="Show password" class="eye-icon" id="eyeIconConfirm">
                                </button>
                                <div class="password-match-error" id="passwordMatchError" style="display: none;">
                                    <span class="error-icon">✗</span>
                                    <span>Password tidak cocok</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column Fields -->
                        <div class="form-column-right" id="rightColumnFields">
                            <!-- Alamat for BUYER -->
                            <div id="buyerFields">
                                <div class="form-group-full">
                                    <textarea id="address" name="address" class="form-control" 
                                              placeholder=" " autocomplete="off" rows="5"></textarea>
                                    <label for="address" class="form-label">Alamat</label>
                                </div>
                            </div>

                            <!-- Store Fields for SELLER (Hidden by default) -->
                            <div id="storeFields" style="display: none;">
                                <div class="form-group-full">
                                    <input type="text" id="storeName" name="store_name" class="form-control" 
                                           placeholder=" " autocomplete="off" maxlength="100">
                                    <label for="storeName" class="form-label">Nama Toko</label>
                                    <div class="char-count" id="storeNameCount" style="display: none;">
                                        <span class="char-current">0</span>/100 karakter
                                    </div>
                                </div>

                                <div class="form-group-full">
                                    <textarea id="storeDescription" name="store_description" class="form-control" 
                                              placeholder=" " autocomplete="off" rows="3"></textarea>
                                    <label for="storeDescription" class="form-label">Deskripsi Toko</label>
                                </div>

                                <div class="form-group-full">
                                    <textarea id="storeAddress" name="store_address" class="form-control" 
                                              placeholder=" " autocomplete="off" rows="2"></textarea>
                                    <label for="storeAddress" class="form-label">Alamat Toko</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-register" id="submitBtnFull">Lanjut</button>
                </form>

                <div class="register-footer">
                    <p>Dengan mendaftar, saya menyetujui <a href="#" style="color: #00AA5B;">Syarat & Ketentuan</a> serta <a href="#" style="color: #00AA5B;">Kebijakan Privasi Nimonspedia.</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer-text">
        <p>&copy; 2025, PT Nimonspedia</p>
    </div>
    <!-- Modal: Email Sudah Terdaftar -->
    <div class="modal-overlay" id="modalEmailExists" style="display: none;">
        <div class="modal-content">
            <h3 class="modal-title">Email sudah terdaftar</h3>
            <p class="modal-message">Masuk dengan email <strong id="modalEmail"></strong>?</p>
            <div class="modal-actions">
                <button type="button" class="modal-btn modal-btn-secondary" id="btnModalChange">Ubah</button>
                <button type="button" class="modal-btn modal-btn-primary" id="btnModalLogin">Masuk</button>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/utils/ajax.js"></script>
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/pages/register.js"></script>
</body>
</html>