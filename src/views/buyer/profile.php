<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'BUYER') {
    header('Location: /login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Nimonspedia</title>
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/pages/buyer-profile.css">
    <link rel="stylesheet" href="/assets/css/components/toast.css">
</head>
<body>
    <?php require BASE_PATH . '/src/views/layouts/navbar.php'; ?>

    <div class="profile-container">
        <?php 
            // Clear flash messages without displaying
            if (isset($_SESSION['flash_message'])) unset($_SESSION['flash_message']);
            if (isset($_SESSION['flash_error'])) unset($_SESSION['flash_error']);
        ?>

        <div class="profile-content">
            <!-- ==================== LEFT SIDEBAR ==================== -->
            <div class="profile-sidebar">
                <!-- User Info Card -->
                <div class="user-info-card">
                    <div class="profile-avatar">
                        <?php echo htmlspecialchars($initial); ?>
                    </div>
                    <div class="user-info-content">
                        <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                        <span class="add-phone-badge">Tambah Nomor HP</span>
                    </div>
                </div>

                <!-- Promo Card -->
                <div class="promo-card">
                    <span class="promo-badge">PLUS</span>
                    <div class="promo-title">Nikmatin Gratis Ongkir tanpa batas!</div>
                    <div class="promo-subtitle">Min. belanja Rp0, bebas biaya aplikasi~</div>
                </div>

                <!-- Payment Options -->
                <div class="payment-card">
                    <div class="payment-item">
                        <div class="payment-left">
                            <div class="payment-icon gopay-icon">G</div>
                            <span class="payment-name">GoPay</span>
                        </div>
                        <span class="payment-action">Aktifkan</span>
                    </div>
                    <div class="payment-item">
                        <div class="payment-left">
                            <div class="payment-icon tkpd-icon">T</div>
                            <span class="payment-name">Tokopedia Card</span>
                        </div>
                        <span class="payment-action">Daftar</span>
                    </div>
                    <div class="payment-item payment-item-clickable" data-page="balance">
                        <div class="payment-left">
                            <div class="payment-icon saldo-icon">$</div>
                            <span class="payment-name">Saldo</span>
                        </div>
                        <span class="payment-balance" id="sidebar-balance-display">Rp<?php echo number_format($user['balance'] ?? 0, 0, ',', '.'); ?></span>
                    </div>
                </div>

                <!-- Kotak Masuk Section -->
                <div class="sidebar-section">
                    <div class="section-header">
                        <span class="section-title">Kotak Masuk</span>
                        <span class="section-arrow">▲</span>
                    </div>
                    <div class="section-content">
                        <div class="section-item">Chat</div>
                        <div class="section-item">Ulasan</div>
                        <div class="section-item">Pesan Bantuan</div>
                        <div class="section-item">Pesanan Dikomplain</div>
                        <div class="section-item">Update</div>
                    </div>
                </div>

                <!-- Pembelian Section -->
                <div class="sidebar-section">
                    <div class="section-header">
                        <span class="section-title">Pembelian</span>
                        <span class="section-arrow">▲</span>
                    </div>
                    <div class="section-content">
                        <div class="section-item">Menunggu Pembayaran</div>
                        <div class="section-item section-item-link" data-page="orders">Daftar Transaksi</div>
                    </div>
                </div>
            </div>

            <!-- ==================== RIGHT MAIN CONTENT ==================== -->
            <div class="profile-right-wrapper">
                <div class="profile-nameplate">
                    <img src="/assets/images/user.png" alt="User Icon" class="user-icon">
                    <h1><?php echo htmlspecialchars($user['name']); ?></h1>
                </div>
                <!-- Tab Navigation -->
                <div class="profile-main">
                    <div class="tab-navigation">
                        <div class="tab-item active">Biodata Diri</div>
                        <div class="tab-item">Daftar Alamat</div>
                        <div class="tab-item">Pembayaran</div>
                        <div class="tab-item">Rekening Bank</div>
                        <div class="tab-item">Notifikasi</div>
                        <div class="tab-item">Mode Tampilan</div>
                        <div class="tab-item">Keamanan</div>
                    </div>

                    <!-- Main Content - 2 Columns -->
                    <div class="profile-main-content">
                        <!-- Left Column - Avatar & Buttons -->
                        <div class="content-left">
                            <div class="avatar-section">
                                <div class="profile-photo-large">
                                    <?php echo htmlspecialchars($initial); ?>
                                </div>
                                <button class="btn-choose-photo">Pilih Foto</button>
                                <div class="photo-info">
                                    Besar file: maksimum 10.000.000 bytes (10 Megabytes).<br>
                                    Ekstensi file yang diperbolehkan: .JPG .JPEG .PNG
                                </div>
                            </div>
                            
                            <div class="action-buttons">
                                <button class="btn-action btn-change-password" id="btnChangePassword">Ubah Kata Sandi</button>
                                <button class="btn-action btn-pin">
                                    PIN Tokopedia
                                </button>
                                <button class="btn-action btn-verify">
                                    Verifikasi Instan
                                </button>
                            </div>
                        </div>

                        <!-- Right Column - Form Fields -->
                        <div class="content-right">
                            <h2 class="form-section-title">Ubah Biodata Diri</h2>
                            
                            <!-- Name -->
                            <div class="form-row">
                                <div class="form-label">Nama</div>
                                <div class="form-value" id="displayName"><?php echo htmlspecialchars($user['name']); ?></div>
                                <a href="#" class="form-link" id="btnChangeName">Ubah</a>
                            </div>

                            <!-- Birth Date -->
                            <div class="form-row">
                                <div class="form-label">Tanggal Lahir</div>
                                <div class="form-value text-muted">Tambah Tanggal Lahir</div>
                                <span class="form-link disabled">Tambah</span>
                            </div>

                            <!-- Gender -->
                            <div class="form-row">
                                <div class="form-label">Jenis Kelamin</div>
                                <div class="form-value text-muted">Tambah Jenis Kelamin</div>
                                <span class="form-link disabled">Tambah</span>
                            </div>

                            <div class="section-divider"></div>
                            <h2 class="form-section-title">Ubah Kontak</h2>

                            <!-- Email -->
                            <div class="form-row">
                                <div class="form-label">Email</div>
                                <div class="form-value">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                    <span class="badge-verified">Terverifikasi</span>
                                </div>
                                <span class="form-link disabled">Ubah</span>
                            </div>

                            <!-- Phone -->
                            <div class="form-row">
                                <div class="form-label">Nomor HP</div>
                                <div class="form-value text-muted">Tambah Nomor HP</div>
                                <span class="form-link disabled">Tambah</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Change Name -->
        <div id="modalChangeName" class="modal-overlay">
            <div class="modal-content">
                <h3 class="modal-title">Ubah Nama</h3>
                <form id="formChangeName" method="POST">
                    <div class="form-group">
                        <label for="newName">Nama Baru</label>
                        <input type="text" id="newName" name="name" class="form-input" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-secondary" id="btnCancelName">Batal</button>
                        <button type="submit" class="btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Change Password -->
        <div id="modalChangePassword" class="modal-overlay">
            <div class="modal-content">
                <h3 class="modal-title">Ubah Password</h3>
                <form id="formChangePassword" action="/buyer/profile/update-password" method="POST">
                    <div class="form-group">
                        <label for="currentPassword">Password Lama</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="currentPassword" name="current_password" class="form-input" required>
                            <button type="button" class="toggle-password-modal" data-target="currentPassword">
                                <img src="/assets/images/eye.png" alt="Show password" class="eye-icon">
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="newPassword">Password Baru</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="newPassword" name="new_password" class="form-input" required>
                            <button type="button" class="toggle-password-modal" data-target="newPassword">
                                <img src="/assets/images/eye.png" alt="Show password" class="eye-icon">
                            </button>
                        </div>
                        <div class="password-requirements-modal" id="passwordRequirementsModal" style="display: none;">
                            <p class="requirement-title">Password harus memenuhi:</p>
                            <ul class="requirement-list">
                                <li id="req-length-modal" class="requirement-item">
                                    <span class="requirement-icon">✗</span>
                                    <span>Minimal 8 karakter</span>
                                </li>
                                <li id="req-uppercase-modal" class="requirement-item">
                                    <span class="requirement-icon">✗</span>
                                    <span>Minimal 1 huruf besar (A-Z)</span>
                                </li>
                                <li id="req-lowercase-modal" class="requirement-item">
                                    <span class="requirement-icon">✗</span>
                                    <span>Minimal 1 huruf kecil (a-z)</span>
                                </li>
                                <li id="req-number-modal" class="requirement-item">
                                    <span class="requirement-icon">✗</span>
                                    <span>Minimal 1 angka (0-9)</span>
                                </li>
                                <li id="req-symbol-modal" class="requirement-item">
                                    <span class="requirement-icon">✗</span>
                                    <span>Minimal 1 simbol (!@#$%^&*)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Konfirmasi Password Baru</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="confirmPassword" name="confirm_password" class="form-input" required>
                            <button type="button" class="toggle-password-modal" data-target="confirmPassword">
                                <img src="/assets/images/eye.png" alt="Show password" class="eye-icon">
                            </button>
                        </div>
                        <div class="password-match-error-modal" id="passwordMatchErrorModal" style="display: none;">
                            <span class="error-icon">✗</span>
                            <span>Password tidak cocok</span>
                        </div>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-secondary" id="btnCancelPassword">Batal</button>
                        <button type="submit" class="btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/utils/ajax.js"></script>
    <script src="/assets/js/components/navbar.js"></script>
    <script src="/assets/js/pages/buyer-profile.js?v=<?php echo time(); ?>"></script>
</body>
</html>