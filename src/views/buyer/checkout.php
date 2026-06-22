<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/assets/css/components/toast.css" rel="stylesheet"></link>
    <link href="/assets/css/components/confirmation-modal.css" rel="stylesheet"></link>
    <link href="/assets/css/pages/checkout.css" rel="stylesheet"></link>
    <title>Checkout - Nimonspedia</title>
</head>
<body>
    <?php use App\Utils\Helpers; ?>
    <?php $deliveryFee = 15000 * count($groupedCart);?> 
    <header class = "header-title"><h1>Checkout</h1></header>
    <main class="container">
        <div class="main-content">
            <section class="card" aria-labelledby="shipping-address-heading">
                <div class="card-header">ALAMAT PENGIRIMAN</div>
                <div class="address-section">
                    <div class="location-icon" aria-hidden="true">📍</div>
                    <div class="address-content">
                        <div class="address-text" id = 'displayAddress'><?php echo htmlspecialchars($buyerInfo['address'])?></div>
                    </div>
                    <button class="btn-change">Ganti</button>
                </div>
            </section>

            <?php $cnt = 0; foreach ($groupedCart as $cart): $cnt++;?>
            <section class="card" aria-labelledby="order-heading-<?php echo $cnt;?>">
                <div class="card-header">PESANAN <?php echo $cnt;?></div>
                <div class="shop-badge">
                    <span class="badge-icon" aria-hidden="true"></span>
                    <?php echo htmlspecialchars($cart['store_info']['store_name']);?>
                </div>
                <?php foreach ($cart['items'] as $item):?>
                <div class="product-item">
                    <img src="<?php echo htmlspecialchars($item['main_image_path'])?>" alt="<?= htmlspecialchars($item['product_name']) ?>" class="product-image">
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($item['product_name']);?></div>
                    </div>
                    <div class="product-price"><?php echo htmlspecialchars(htmlspecialchars($item['quantity']) . " x " . htmlspecialchars(Helpers::formatRupiah($item['price'])));?></div>
                </div>

                <!-- <div class="protection-box">
                    <input type="checkbox" class="checkbox" id="protection1" checked>
                    <label for="protection1" class="protection-text">
                        🛡️ <strong>Proteksi Rusak Total 6 bulan</strong> (Rp9.450)
                    </label>
                </div> -->
                <?php endforeach; ?>
                <div class="shipping-box">
                    <div class="shipping-header" onclick="toggleShipping()">
                        <div>
                            <strong>Kargo (Rp15.000)</strong> <span style="font-size: 12px; color: #6d7588;">Biasa COD</span>
                            <!-- <div style="font-size: 13px; color: #6d7588; margin-top: 5px;">Estimasi tiba 3 - 7 Nov</div> -->
                        </div>
                        <span id="arrow" aria-hidden="true">▼</span>
                    </div>   
                </div>

                <div class="note-section" role="button" tabindex="0" aria-label="Tambahkan catatan untuk pesanan">
                    <span aria-hidden="true">📝</span>
                    <span>Kasih Catatan</span>
                    <span style="margin-left: auto; color: black;">0/200</span>
                    <span aria-hidden="true">›</span>
                </div>
            </section>
            <?php endforeach;?>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar">
            <section class="card" aria-labelledby="payment-summary-heading">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div class="card-header" style="margin: 0;">Metode Pembayaran</div>
                    <a href="#" class="view-all">Lihat Semua</a>
                </div>

                <fieldset  class="payment-methods">
                    <legend class="sr-only">Pilih metode pembayaran</legend>
                    <div class="payment-method active">
                            <label for="payment-saldo" style="display: contents; cursor: pointer;">
                            <img src="https://lf-web-assets.tokopedia-static.net/obj/tokopedia-web-sg/zeus_v2/60674228.png" 
                                 alt="" 
                                 loading="lazy">
                            <div class="payment-name">
                                Saldo 
                                <span <?php if ($buyerInfo['balance'] < $grandTotal + $deliveryFee) {echo 'style="color: #dc3545;font-weight: 500;"';}?>>
                                    <?php echo '(' . Helpers::formatRupiah($buyerInfo['balance']) . ')'; ?>
                                </span>
                            </div>
                        </label>
                        <input type="radio" name="payment" id="payment-saldo" class="radio" checked>
                    </div>
                    <div class="payment-method disabled">
                        <label for="payment-bca" style="display: contents; cursor: not-allowed;">
                            <img class="payment-icon" 
                                 src="https://images.tokopedia.net/img/payment/icons/bca.png" 
                                 alt="" 
                                 loading="lazy">
                            <div class="payment-name">BCA Virtual Account</div>
                        </label>
                        <input type="radio" id="payment-bca" name="payment" class="radio">
                    </div>

                    <div class="payment-method disabled">
                        <label for="payment-alfamart" style="display: contents; cursor: not-allowed;">
                            <img class="payment-icon" 
                                 src="https://images.tokopedia.net/img/payment/icons/alfamart.png" 
                                 alt="" 
                                 loading="lazy">
                            <div class="payment-name">Alfamart / Alfamidi / Lawson / Dan+Dan</div>
                        </label>
                        <input type="radio" name="payment" id="payment-alfamart" class="radio">
                    </div>

                    <div class="payment-method disabled">
                        <label for="payment-mandiri" style="display: contents; cursor: not-allowed;">
                            <img class="payment-icon" 
                                 src="https://images.tokopedia.net/img/payment/icons/mandiri.png" 
                                 alt="" 
                                 loading="lazy">
                            <div class="payment-name">Mandiri Virtual Account</div>
                        </label>
                        <input type="radio" name="payment" id="payment-mandiri" class="radio">
                    </div>

                    <div class="payment-method disabled">
                        <label for="payment-bri" style="display: contents; cursor: not-allowed;">
                            <img class="payment-icon" 
                                 src="https://images.tokopedia.net/img/payment/icons/briva.png" 
                                 alt="" 
                                 loading="lazy">
                            <div class="payment-name">BRI Virtual Account</div>
                        </label>
                        <input type="radio" name="payment" id="payment-bri" class="radio">
                    </div>
                </fieldset>

                <div class="promo-banner" role="button" tabindex="0" aria-label="Pakai promo biar makin hemat">
                <img alt="promo icon" src="https://p16-assets-sg.tokopedia-static.net/tos-alisg-i-cqp9s0kcd0-sg/asts/purchase-platform/icons/promo-coupon.svg" class="promo-icon" loading="lazy">
                    <span class="promo-text">Pakai promo biar makin hemat!</span>
                    <svg class="nest-icon " width="24" height="24" fill="rgb(var(--NN500,141,150,170))" viewBox="0 0 24 24" aria-hidden="true"><path d="M9.5 17.75a.75.75 0 0 1-.5-1.28L13.44 12 9 7.53a.75.75 0 0 1 1-1.06l5 5a.75.75 0 0 1 0 1.06l-5 5a.74.74 0 0 1-.5.22Z"></path></svg>
                </div>

                <div class="summary-section">
                    <h3 style="font-size: 16px; margin-bottom: 15px;">Cek ringkasan transaksimu, yuk</h3>
                    
                    <div class="summary-row">
                        <span class="summary-label">Total Harga (<?php echo htmlspecialchars($total_items);?> Barang)</span>
                        <span class="summary-value"><?php echo htmlspecialchars(Helpers::formatRupiah($grandTotal));?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Total Ongkos Kirim</span>
                        <span class="summary-value"><?php echo Helpers::formatRupiah($deliveryFee);?></span>
                    </div>

                    <div class="summary-row summary-total">
                        <span class="summary-label">Total Tagihan</span>
                        <span class="summary-value"><?php echo Helpers::formatRupiah($grandTotal + $deliveryFee);?></span>
                    </div>

                    <div class="summary-row">
                        <?php if ($buyerInfo['balance'] < $grandTotal + $deliveryFee): ?>
                            <span class="summary-label" style="color: #dc3545;" role="alert">*Saldo anda tidak cukup</span>
                        <?php else: ?>
                            <span class="summary-label">Sisa saldo</span>
                            <span class="summary-value">
                                <?= Helpers::formatRupiah($buyerInfo['balance'] - ($grandTotal + $deliveryFee)) ?>
                            </span>
                        <?php endif; ?>

                    </div>

                </div>

                <form
                action="/process-checkout" 
                method="POST">
                    <button class="btn-checkout" 
                            type = 'submit' 
                            <?= ($buyerInfo['balance'] < $grandTotal + $deliveryFee) ? 'disabled' : '' ?>>
                        <svg class="nest-icon css-gx865n" width="24" height="24" fill="currentcolor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M17.641 5.18a3.46 3.46 0 0 0 1.439.37 1.68 1.68 0 0 1 1.61 1.84v3.5c0 5.42-3.37 8.21-6.69 10.21a3 3 0 0 1-2.01.64 3.7 3.7 0 0 1-2-.6c-4.05-2.33-6.76-4.97-6.76-10.25v-3.5a1.75 1.75 0 0 1 1.65-1.84 3.57 3.57 0 0 0 2.41-1.26 6.46 6.46 0 0 1 4.69-2.05 5.9 5.9 0 0 1 4.51 2 3.46 3.46 0 0 0 1.151.94ZM13.23 19.89c4.25-2.61 6-5.21 6-9l.02-3.5c0-.08-.01-.34-.15-.34a4.89 4.89 0 0 1-3.62-1.72A4.42 4.42 0 0 0 12 3.74a5 5 0 0 0-3.71 1.67 4.92 4.92 0 0 1-3.35 1.64c-.07 0-.15.18-.15.34v3.54c0 4.57 2.28 6.82 6 8.95.362.25.79.39 1.23.4a1.51 1.51 0 0 0 1.07-.28l.14-.11ZM11 13l3-3a.75.75 0 0 1 1 1l-3.46 3.53a.74.74 0 0 1-.53.22.78.78 0 0 1-.51-.2l-2.08-1.91a.75.75 0 0 1 1-1.11L11 13Z"></path></svg>
                        <span>Bayar Sekarang</span>
                    </button>
                </form>

                <div class="terms-text">
                    Dengan melanjutkan pembayaran, kamu menyetujui <a href="#">S&K Asuransi Pengiriman & Proteksi</a>
                </div>
            </section>
        </aside>
    </div>

    <div class="modal" id="editModal" role="dialog" aria-labelledby="modal-title" aria-modal="true">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Alamat</h2>
                <button class="close-modal">×</button>
            </div>
            <form id="editForm" action="/profile/update" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="inputAddress">Alamat</label>
                    <input type="text" id="inputAddress" name="address" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="saldo-modal-overlay" id="saldoModalOverlay" onclick="closeSaldoModalOnOverlay(event)"
        role="dialog"
         aria-labelledby="saldo-modal-title"
         aria-modal="true">
        <div class="saldo-modal-container">
            <button class="saldo-modal-close" onclick="closeSaldoModal()" type="button" aria-label="Tutup modal">
                <svg viewBox="0 0 24 24" aria-hidden="true">>
                    <path d="M18 6L6 18M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <div class="saldo-modal-header">
                <div class="saldo-modal-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h2 class="saldo-modal-title">Saldo Tidak Cukup</h2>
                <p class="saldo-modal-subtitle">Mohon isi saldo untuk melanjutkan</p>
            </div>

            <div class="saldo-modal-body">
                <div class="saldo-info">
                    <div class="saldo-row">
                        <span class="saldo-label">Total Belanja</span>
                        <span class="saldo-value"><?php echo Helpers::formatRupiah($grandTotal + $deliveryFee);?></span>
                    </div>
                    <div class="saldo-row">
                        <span class="saldo-label">Saldo Saat Ini</span>
                        <span class="saldo-value"><?php echo Helpers::formatRupiah($buyerInfo['balance']);?></span>
                    </div>
                    <div class="saldo-row">
                        <span class="saldo-label">Kekurangan</span>
                        <span class="saldo-value highlight"><?php echo Helpers::formatRupiah($grandTotal + $deliveryFee - $buyerInfo['balance']);?></span>
                    </div>
                </div>

                <div class="info-message" role="alert">
                    <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="#856404">
                        <circle cx="12" cy="12" r="10" stroke-width="2"/>
                        <path d="M12 16v-4m0-4h.01" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <p class="info-text">
                        Silakan top up saldo Anda terlebih dahulu untuk melanjutkan transaksi ini.
                    </p>
                </div>
            </div>

            <div class="saldo-modal-footer">
                <button class="btn btn-secondary" onclick="closeSaldoModal()">
                    Batal
                </button>
                <button class="btn btn-primary" onclick="window.location.href='buyer/profile'" >
                    Isi Saldo
                </button>
            </div>
        </div>
    </main>


    <script src="/assets/js/utils/ajax.js"></script>
    <script src="/assets/js/components/toast.js"></script>
    <script src="/assets/js/components/confirmation-modal.js"></script>
    <script src="/assets/js/pages/checkout.js"></script>

    <?php if ($buyerInfo['balance'] < $grandTotal + $deliveryFee): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                openSaldoModal();
            });
        </script>
    <?php endif; ?>

    <?php Helpers::showToast();?>

</body>
</html>