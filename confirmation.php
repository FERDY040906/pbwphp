<?php
session_start();
// Optional: Enforce login? "jika user ingin memesan... harus lewati login".
// Confirmation is AFTER booking. So usually user is logged in.
// But we might want to allow viewing old confirmations if we have a hash.
// For now, let's just start session and include header.
require 'includes/header.php';
?>

<!-- Main Content -->
<div class="container" style="padding-top: 2rem;">
    <div class="confirmation-container">
        <!-- Success Header -->
        <div class="success-header">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h1>Pemesanan Berhasil!</h1>
            <p>Terima kasih telah memilih FERDYLUXE. Pemesanan Anda telah dikonfirmasi dan detailnya telah dikirim ke
                email Anda.</p>
        </div>

        <!-- Confirmation Card -->
        <div class="confirmation-card">
            <div class="confirmation-header">
                <h2>Konfirmasi Pemesanan</h2>
                <div class="booking-status">
                    <i class="fas fa-check-circle"></i>
                    <span id="bookingStatus">Dikonfirmasi</span>
                </div>
            </div>

            <div class="confirmation-grid">
                <!-- Order Details -->
                <div class="order-details">
                    <h3>Detail Pembayaran</h3>
                    <div class="detail-row">
                        <span class="detail-label">ID Pemesanan</span>
                        <span class="detail-value" id="bookingId">Loading...</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Tanggal Pemesanan</span>
                        <span class="detail-value" id="bookingDate">Loading...</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Metode Pembayaran</span>
                        <span class="detail-value" id="paymentMethod">Loading...</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status Pembayaran</span>
                        <span class="detail-value" id="paymentStatus">Loading...</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Subtotal</span>
                        <span class="detail-value" id="subtotal">Loading...</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Pajak & Service (10%)</span>
                        <span class="detail-value" id="tax">Loading...</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Biaya Admin</span>
                        <span class="detail-value" id="adminFee">Loading...</span>
                    </div>
                    <div class="detail-row total">
                        <span class="detail-label">Total Pembayaran</span>
                        <span class="detail-value" id="totalAmount">Loading...</span>
                    </div>
                </div>

                <!-- Booking Info -->
                <div class="booking-info">
                    <h3>Informasi Penginapan</h3>
                    <div class="info-item">
                        <h4>Nama Properti</h4>
                        <p id="propertyName">Loading...</p>
                    </div>
                    <div class="info-item">
                        <h4>Check-in</h4>
                        <p id="checkInDate">Loading...</p>
                    </div>
                    <div class="info-item">
                        <h4>Check-out</h4>
                        <p id="checkOutDate">Loading...</p>
                    </div>
                    <div class="info-item">
                        <h4>Durasi Menginap</h4>
                        <p id="duration">Loading...</p>
                    </div>
                    <div class="info-item">
                        <h4>Jumlah Tamu</h4>
                        <p id="guestCount">Loading...</p>
                    </div>
                </div>
            </div>

            <!-- Property Details -->
            <div class="property-details">
                <img src="" alt="" class="property-image" id="propertyImage">
                <div class="property-info">
                    <h3 id="propertyTitle">Loading...</h3>
                    <p id="propertyAddress">Loading...</p>
                    <div class="property-features">
                        <div class="property-feature">
                            <i class="fas fa-bed"></i>
                            <span id="bedroomCount">Loading...</span>
                        </div>
                        <div class="property-feature">
                            <i class="fas fa-bath"></i>
                            <span id="bathroomCount">Loading...</span>
                        </div>
                        <div class="property-feature">
                            <i class="fas fa-swimming-pool"></i>
                            <span>Kolam Renang Pribadi</span>
                        </div>
                        <div class="property-feature">
                            <i class="fas fa-wifi"></i>
                            <span>WiFi Gratis</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="booking-info" style="margin-top: 2rem;">
                <h3>Informasi Pelanggan</h3>
                <div class="info-item">
                    <h4>Nama Lengkap</h4>
                    <p id="customerName">Loading...</p>
                </div>
                <div class="info-item">
                    <h4>Email</h4>
                    <p id="customerEmail">Loading...</p>
                </div>
                <div class="info-item">
                    <h4>Nomor Telepon</h4>
                    <p id="customerPhone">Loading...</p>
                </div>
                <div class="info-item">
                    <h4>Permintaan Khusus</h4>
                    <p id="specialRequest">Loading...</p>
                </div>
            </div>

            <!-- Countdown Timer -->
            <div class="countdown-timer">
                <h4><i class="fas fa-clock"></i> Waktu Check-in Dimulai Dalam:</h4>
                <div class="timer-display" id="countdownTimer">
                    <div class="timer-unit">
                        <div class="timer-value" id="days">00</div>
                        <div class="timer-label">Hari</div>
                    </div>
                    <div class="timer-unit">
                        <div class="timer-value" id="hours">00</div>
                        <div class="timer-label">Jam</div>
                    </div>
                    <div class="timer-unit">
                        <div class="timer-value" id="minutes">00</div>
                        <div class="timer-label">Menit</div>
                    </div>
                    <div class="timer-unit">
                        <div class="timer-value" id="seconds">00</div>
                        <div class="timer-label">Detik</div>
                    </div>
                </div>
            </div>

            <!-- Important Notes -->
            <div class="important-notes">
                <h3><i class="fas fa-exclamation-circle"></i> Catatan Penting</h3>
                <ul>
                    <li>Harap tiba 15 menit sebelum waktu check-in untuk proses administrasi</li>
                    <li>Check-out paling lambat pukul 12:00 WIB</li>
                    <li>Bawa identitas asli (KTP/Passport) untuk verifikasi saat check-in</li>
                    <li>Kunci akan diberikan saat check-in di lokasi properti</li>
                    <li>Untuk perubahan atau pembatalan, hubungi kami minimal 48 jam sebelumnya</li>
                    <li>Kebijakan tidak merokok berlaku di seluruh area dalam ruangan</li>
                    <li>Parkir tersedia untuk maksimal 2 kendaraan</li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="confirmation-actions">
                <button class="btn-action btn-primary" onclick="printConfirmation()">
                    <i class="fas fa-print"></i> Cetak Konfirmasi
                </button>
                <button class="btn-action btn-secondary" onclick="window.location.href='index.php'">
                    <i class="fas fa-home"></i> Kembali ke Beranda
                </button>
                <button class="btn-action btn-primary" onclick="window.location.href='index.php#booking-contact'">
                    <i class="fas fa-calendar-plus"></i> Pesan Lagi
                </button>
            </div>
        </div>

        <!-- Download Section -->
        <div class="download-section">
            <h3>Unduh Dokumen Pemesanan</h3>
            <div class="download-options">
                <button class="download-btn" onclick="downloadPDF()">
                    <i class="fas fa-file-pdf"></i> Invoice PDF
                </button>
                <button class="download-btn" onclick="downloadVoucher()">
                    <i class="fas fa-ticket-alt"></i> Voucher Digital
                </button>
                <button class="download-btn" onclick="downloadReceipt()">
                    <i class="fas fa-receipt"></i> Bukti Pembayaran
                </button>
            </div>
        </div>

        <!-- Share Section -->
        <div class="share-section">
            <h3>Bagikan Konfirmasi Pemesanan</h3>
            <p>Bagikan detail pemesanan Anda dengan teman atau keluarga</p>
            <div class="social-share">
                <button class="social-btn whatsapp" onclick="shareWhatsApp()">
                    <i class="fab fa-whatsapp"></i>
                </button>
                <button class="social-btn email" onclick="shareEmail()">
                    <i class="fas fa-envelope"></i>
                </button>
                <button class="social-btn copy" onclick="copyToClipboard()">
                    <i class="fas fa-copy"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- INVOICE PRINT LAYOUT (Hidden on screen) -->
<div id="invoice-print-area" style="display: none;">
    <div class="invoice-header">
        <div class="invoice-brand">
            <h1>FERDYLUXE</h1>
            <p>Luxury Hotel & Resort</p>
        </div>
        <div class="invoice-meta">
            <h2>INVOICE</h2>
            <p>No. Invoice: <span id="inv-id">Loading...</span></p>
            <p>Tanggal: <span id="inv-date">Loading...</span></p>
            <p>Status: <span id="inv-status">LUNAS</span></p>
        </div>
    </div>

    <div class="invoice-body">
        <div class="invoice-section">
            <h3 class="inv-title">Ditagihkan Kepada</h3>
            <p><strong id="inv-customer-name">Loading...</strong></p>
            <p id="inv-customer-email">Loading...</p>
            <p id="inv-customer-phone">Loading...</p>
        </div>

        <div class="invoice-section">
            <h3 class="inv-title">Detail Pemesanan</h3>
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>Deskripsi</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Properti</td>
                        <td id="inv-property">Loading...</td>
                    </tr>
                    <tr>
                        <td>Check-in</td>
                        <td id="inv-checkin">Loading...</td>
                    </tr>
                    <tr>
                        <td>Check-out</td>
                        <td id="inv-checkout">Loading...</td>
                    </tr>
                    <tr>
                        <td>Durasi</td>
                        <td id="inv-duration">Loading...</td>
                    </tr>
                    <tr>
                        <td>Tamu</td>
                        <td id="inv-guests">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="invoice-section">
            <h3 class="inv-title">Ringkasan Pembayaran</h3>
            <table class="inv-calc-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Harga Kamar x <span id="inv-night-count">0</span> Malam</td>
                        <td class="text-right" id="inv-subtotal">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Pajak & Layanan (10%)</td>
                        <td class="text-right" id="inv-tax">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Biaya Admin</td>
                        <td class="text-right" id="inv-admin">Rp 0</td>
                    </tr>
                    <tr class="inv-total-row">
                        <td>TOTAL PEMBAYARAN</td>
                        <td class="text-right" id="inv-total">Rp 0</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="invoice-footer">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p><small>FERDYLUXE Hotel & Resort | Jl. Contoh No. 123, Bali | support@ferdyluxe.com</small></p>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>