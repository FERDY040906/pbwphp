<?php
session_start();
// Enforce Login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require 'includes/header.php';
?>

<!-- Main Content -->
<div class="container" style="padding-top: 2rem;">
    <div class="payment-container">
        <!-- Header -->
        <div class="payment-header">
            <h1>Pembayaran</h1>
            <p>Lengkapi pembayaran Anda untuk mengkonfirmasi pemesanan</p>
        </div>

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step completed">
                <div class="step-circle">
                    <i class="fas fa-check"></i>
                </div>
                <div class="step-label">Pilih Kamar</div>
            </div>
            <div class="step completed">
                <div class="step-circle">
                    <i class="fas fa-check"></i>
                </div>
                <div class="step-label">Data Diri</div>
            </div>
            <div class="step active">
                <div class="step-circle">3</div>
                <div class="step-label">Pembayaran</div>
            </div>
            <div class="step">
                <div class="step-circle">4</div>
                <div class="step-label">Konfirmasi</div>
            </div>
        </div>

        <!-- Payment Content -->
        <div class="payment-content">
            <!-- Order Summary -->
            <div class="order-summary">
                <h2>Ringkasan Pesanan</h2>

                <!-- Villa Item -->
                <div class="order-item" id="villaOrder">
                    <img src="" alt="" class="order-item-img" id="orderItemImage">
                    <div class="order-item-info">
                        <h4 id="roomName">Loading...</h4>
                        <div class="order-item-meta">
                            <div class="order-meta-item">
                                <i class="fas fa-calendar-check"></i>
                                <span id="checkInDate">Loading...</span>
                            </div>
                            <div class="order-meta-item">
                                <i class="fas fa-calendar-times"></i>
                                <span id="checkOutDate">Loading...</span>
                            </div>
                            <div class="order-meta-item">
                                <i class="fas fa-users"></i>
                                <span id="guestCount">Loading...</span>
                            </div>
                            <div class="order-meta-item">
                                <i class="fas fa-moon"></i>
                                <span id="nightCount">Loading...</span>
                            </div>
                        </div>
                    </div>
                    <div class="order-item-price" id="roomPrice">Loading...</div>
                </div>

                <!-- Price Breakdown -->
                <div class="price-breakdown">
                    <div class="price-row">
                        <span>Harga Kamar</span>
                        <span id="subtotalPrice">Loading...</span>
                    </div>
                    <div class="price-row">
                        <span>Pajak & Service Charge (10%)</span>
                        <span id="taxAmount">Loading...</span>
                    </div>
                    <div class="price-row">
                        <span>Biaya Admin</span>
                        <span id="adminFee">Rp 50.000</span>
                    </div>
                    <div class="price-row total">
                        <span>Total Pembayaran</span>
                        <span id="totalPrice">Loading...</span>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="payment-methods">
                <h2>Metode Pembayaran</h2>

                <!-- Payment Tabs -->
                <div class="payment-tabs">
                    <button class="payment-tab active" data-tab="bank">Transfer Bank</button>
                    <button class="payment-tab" data-tab="credit">Kartu Kredit</button>
                    <button class="payment-tab" data-tab="ewallet">E-Wallet</button>
                </div>

                <!-- Bank Transfer -->
                <div class="payment-tab-content active" id="bankTab">
                    <div class="method-card active" data-method="bca">
                        <div class="method-card-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="method-card-info">
                            <h4>BCA - Bank Central Asia</h4>
                            <p>Transfer ke rekening BCA Virtual Account</p>
                        </div>
                    </div>

                    <div class="method-card" data-method="mandiri">
                        <div class="method-card-icon">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <div class="method-card-info">
                            <h4>Bank Mandiri</h4>
                            <p>Transfer ke rekening Mandiri Virtual Account</p>
                        </div>
                    </div>

                    <div class="method-card" data-method="bni">
                        <div class="method-card-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="method-card-info">
                            <h4>BNI</h4>
                            <p>Transfer ke rekening BNI Virtual Account</p>
                        </div>
                    </div>

                    <div class="payment-instruction">
                        <h4 style="margin: 1.5rem 0 1rem 0; color: #4b2c20;">Instruksi Pembayaran:</h4>
                        <div id="bankInstruction" style="background: #f8f5f1; padding: 1rem; border-radius: 10px;">
                            <p><strong>1.</strong> Pilih menu Transfer di ATM/Internet Banking/Mobile Banking</p>
                            <p><strong>2.</strong> Masukkan nomor Virtual Account: <strong
                                    id="vaNumber">8801234567890123</strong></p>
                            <p><strong>3.</strong> Masukkan jumlah yang harus dibayar: <strong
                                    id="paymentAmount">Loading...</strong></p>
                            <p><strong>4.</strong> Konfirmasi pembayaran</p>
                            <p><strong>5.</strong> Simpan bukti transfer Anda</p>
                        </div>
                    </div>
                </div>

                <!-- Credit Card -->
                <div class="payment-tab-content" id="creditTab">
                    <div class="payment-form">
                        <div style="text-align: right; margin-bottom: 1rem;">
                            <button type="button" onclick="fillCreditCardTest()"
                                style="font-size: 0.8rem; padding: 5px 10px; background: #eee; border: none; border-radius: 4px; cursor: pointer;">Auto-Fill
                                Test</button>
                        </div>
                        <div class="form-group">
                            <label for="cardNumber"><i class="fas fa-credit-card"></i> Nomor Kartu</label>
                            <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
                        </div>

                        <div class="card-input-group">
                            <div class="form-group">
                                <label for="cardExpiry"><i class="fas fa-calendar-alt"></i> Masa Berlaku</label>
                                <input type="text" id="cardExpiry" placeholder="MM/YY" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label for="cardCVC"><i class="fas fa-lock"></i> CVC</label>
                                <input type="password" id="cardCVC" placeholder="123" maxlength="3">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cardName"><i class="fas fa-user"></i> Nama di Kartu</label>
                            <input type="text" id="cardName" placeholder="NAMA DI KARTU">
                        </div>
                    </div>
                </div>

                <!-- E-Wallet -->
                <div class="payment-tab-content" id="ewalletTab">
                    <div class="method-card active" data-method="gopay">
                        <div class="method-card-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="method-card-info">
                            <h4>GoPay</h4>
                            <p>Bayar dengan QR Code GoPay</p>
                        </div>
                    </div>

                    <div class="method-card" data-method="ovo">
                        <div class="method-card-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="method-card-info">
                            <h4>OVO</h4>
                            <p>Bayar dengan OVO Cash</p>
                        </div>
                    </div>

                    <div class="method-card" data-method="dana">
                        <div class="method-card-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div class="method-card-info">
                            <h4>DANA</h4>
                            <p>Bayar dengan QRIS DANA</p>
                        </div>
                    </div>

                    <div class="payment-instruction">
                        <h4 style="margin: 1.5rem 0 1rem 0; color: #4b2c20;">Instruksi Pembayaran:</h4>
                        <div id="ewalletInstruction" style="background: #f8f5f1; padding: 1rem; border-radius: 10px;">
                            <p><strong>1.</strong> Klik tombol "Bayar Sekarang"</p>
                            <p><strong>2.</strong> Anda akan diarahkan ke halaman pembayaran</p>
                            <p><strong>3.</strong> Pilih metode pembayaran yang dipilih</p>
                            <p><strong>4.</strong> Selesaikan pembayaran di aplikasi</p>
                            <p><strong>5.</strong> Kembali ke halaman ini untuk konfirmasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="customer-info">
            <h2>Informasi Pelanggan</h2>
            <div class="customer-details">
                <div class="customer-detail-item">
                    <h4>Nama Lengkap</h4>
                    <p id="customerName">Loading...</p>
                </div>
                <div class="customer-detail-item">
                    <h4>Email</h4>
                    <p id="customerEmail">Loading...</p>
                </div>
                <div class="customer-detail-item">
                    <h4>Nomor Telepon</h4>
                    <p id="customerPhone">Loading...</p>
                </div>
                <div class="customer-detail-item">
                    <h4>ID Pemesanan</h4>
                    <p id="bookingId">FDLX-2024-001234</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="payment-actions">
            <button class="btn-back" onclick="window.location.href='index.php#booking-contact'">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button class="btn-pay" id="payButton">
                <i class="fas fa-lock"></i> Bayar Sekarang
            </button>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>