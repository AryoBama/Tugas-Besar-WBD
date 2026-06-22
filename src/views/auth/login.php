<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Nimonspedia</title>
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/components/toast.css">
    <link rel="stylesheet" href="/assets/css/pages/login.css">
</head>
<body>
    <div class="login-container">
        <img src="/assets/images/default_produk.jpg" alt="Login Banner - Nimonspedia Shopping Illustration" class="login-image">
        <a href="/" class="login-logo">Nimonspedia</a>
        <div class="login-content">

            <div class="login-header">
                <h1 class="login-title">Masuk ke Nimonspedia</h1>
                <a href="/register">Daftar</a>
            </div>

            <form action="/login" method="POST" class="login-form" id="loginForm" autocomplete="on">
                <!-- Email Step -->
                <div class="form-group email-group" style="width: 100%;">
                    <input type="email" id="email" name="email" class="form-control" 
                           placeholder=" " autocomplete="email">
                    <label for="email" class="form-label">Email</label>
                </div>
                <div class="form-example">
                    <p>Contoh: email@nimonspedia.com</p>
                </div>
                
                <!-- Password Step -->
                <div class="password-step" style="display: none; width: 100%;">
                    <!-- Email Display with Edit Button -->
                    <div class="email-display">
                        <div class="email-info">
                            <label class="email-label">Email</label>
                            <div class="email-value" id="emailDisplay"></div>
                        </div>
                        <button type="button" class="btn-edit-email" id="editEmailBtn" title="Edit email">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="form-group password-group" style="width: 100%;">
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder=" " autocomplete="off">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <button type="button" class="toggle-password" id="togglePassword">
                            <img src="/assets/images/eye.png" alt="Show password" class="eye-icon" id="eyeIcon">
                        </button>
                    </div>
                    
                    <a href="/forgot-password" class="forgot-password">Lupa kata sandi?</a>
                </div>
                
                <div class="help" id="helpSection">
                    <p>Butuh bantuan?</p>
                </div>

                <button type="submit" class="btn-login" id="submitBtn">Selanjutnya</button>
            </form>

            <div class="auth-separator">
                <span class="auth-separator-text">atau masuk dengan</span>
            </div>

            <div class="auth-options">
                <button class="auth-button">
                    <img src="/assets/images/qr-code.svg" alt="QR Code" onerror="this.style.display='none'">
                    <span>Scan Kode QR</span>
                </button>
                
                <button class="auth-button">
                    <img src="/assets/images/google.svg" alt="Google" onerror="this.style.display='none'">
                    <span>Google</span>
                </button>

                <button class="auth-button">
                    <img src="/assets/images/tiktok.svg" alt="TikTok" onerror="this.style.display='none'">
                    <span>Masuk dengan TikTok</span>
                </button>
            </div>
        </div>
        <div class="login-footer">
            <p>&copy; 2025, PT Nimonspedia</p>
        </div>
    </div>
    
    <!-- Modal: Email Belum Terdaftar -->
    <div class="modal-overlay" id="modalEmailNotFound" style="display: none;">
        <div class="modal-content">
            <h3 class="modal-title">Email belum terdaftar</h3>
            <p class="modal-message">Lanjut daftar dengan email ini <strong id="modalEmailNotFound_email"></strong>?</p>
            <div class="modal-actions">
                <button type="button" class="modal-btn modal-btn-secondary" id="btnModalCancel">Ubah</button>
                <button type="button" class="modal-btn modal-btn-primary" id="btnModalRegister">Ya, Daftar</button>
            </div>
        </div>
    </div>

    
    <script src="/assets/js/utils/ajax.js"></script>
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/pages/login.js"></script>
</body>
</html>
