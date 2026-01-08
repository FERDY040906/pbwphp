<?php
session_start();

// Cek Login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/koneksi.php';

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama_lengkap'];
$email = $_SESSION['email'];
$hp = $_SESSION['no_hp'];

// Fetch Booking History using View (Security Best Practice)
$sql = "SELECT * FROM v_riwayat_pesanan 
        WHERE id_pengguna = ? 
        ORDER BY dibuat_pada DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$riwayat = $stmt->fetchAll();

// Include Header (Standardized)
require 'includes/header.php';
?>

<!-- Custom CSS for Profile Page -->
<style>
    .profile-hero {
        background-color: #2c1a12;
        color: white;
        padding: 120px 0 60px;
        text-align: center;
        background-image: url("https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80");
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .profile-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
    }

    .profile-hero-content {
        position: relative;
        z-index: 2;
    }

    .profile-section {
        padding: 4rem 0;
        background: #f8f5f1;
        min-height: 60vh;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 2.5fr;
        gap: 2rem;
    }

    .profile-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        height: fit-content;
        text-align: center;
    }

    .user-avatar-large {
        width: 100px;
        height: 100px;
        background: #c09e5b;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        margin: 0 auto 1.5rem;
    }

    .profile-details {
        text-align: left;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid #eee;
    }

    .detail-row {
        margin-bottom: 1rem;
    }

    .detail-label {
        font-size: 0.85rem;
        color: #888;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 1.05rem;
        color: #333;
        font-weight: 600;
    }

    .history-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid #eee;
        padding-bottom: 1rem;
    }

    .booking-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .booking-item {
        border: 1px solid #ececec;
        border-radius: 10px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        align-items: center;
    }

    .booking-item:hover {
        border-color: #c09e5b;
        box-shadow: 0 5px 15px rgba(192, 158, 91, 0.1);
        transform: translateY(-2px);
    }

    .booking-icon {
        width: 60px;
        height: 60px;
        background: #f8f5f1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c09e5b;
        font-size: 1.5rem;
    }

    .booking-info {
        flex: 1;
    }

    .booking-meta {
        flex: 1;
        min-width: 150px;
        text-align: right;
    }

    .booking-id {
        font-family: monospace;
        color: #888;
        font-size: 0.9rem;
    }

    .room-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #4b2c20;
        margin: 5px 0;
        font-family: 'Playfair Display', serif;
    }

    .btn-detail {
        padding: 8px 20px;
        border: 2px solid #c09e5b;
        color: #c09e5b;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-block;
        margin-top: 5px;
    }

    .btn-detail:hover {
        background: #c09e5b;
        color: white;
    }

    /* Override status badges from styles.css if needed or reuse them */
    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .status-menunggu {
        background: rgba(245, 127, 23, 0.1);
        color: #f57f17;
    }

    .status-dikonfirmasi,
    .status-paid {
        background: rgba(46, 125, 50, 0.1);
        color: #2e7d32;
    }

    .status-completed {
        background: rgba(2, 136, 209, 0.1);
        color: #0288d1;
    }

    .status-ditolak,
    .status-dibatalkan {
        background: rgba(211, 47, 47, 0.1);
        color: #c62828;
    }

    @media (max-width: 900px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .booking-item {
            text-align: center;
            flex-direction: column;
        }

        .booking-meta {
            text-align: center;
        }
    }
</style>

<div class="profile-hero">
    <div class="container profile-hero-content">
        <h1>Akun Saya</h1>
        <p>Kelola profil dan lihat riwayat pemesanan Anda</p>
    </div>
</div>

<section class="container profile-section">
    <div class="profile-grid">
        <!-- Sidebar Profil -->
        <aside>
            <div class="profile-card">
                <div class="user-avatar-large">
                    <?php echo strtoupper(substr($nama, 0, 1)); ?>
                </div>
                <h3><?php echo htmlspecialchars($nama); ?></h3>
                <p style="color:#777;">Pelanggan Setia</p>

                <div class="profile-details">
                    <div class="detail-row">
                        <span class="detail-label">Email</span>
                        <span class="detail-value"><?php echo htmlspecialchars($email); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">No. Handphone</span>
                        <span class="detail-value"><?php echo htmlspecialchars($hp); ?></span>
                    </div>
                </div>

                <a href="logout.php"
                    style="display: block; width: 100%; padding: 12px; background: #d32f2f; color: white; text-align: center; border-radius: 8px; text-decoration: none; margin-top: 2rem; font-weight: 500; transition: background 0.3s;">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </div>
        </aside>

        <!-- Konten Riwayat -->
        <main>
            <div class="history-card" id="history">
                <div class="history-header">
                    <h2 style="font-family: 'Playfair Display', serif; margin:0; color: #4b2c20;">Riwayat Pesanan</h2>
                    <?php if (count($riwayat) > 0): ?>
                        <span
                            style="background: #4b2c20; color: white; padding: 2px 10px; border-radius: 10px; font-size: 0.9rem;"><?php echo count($riwayat); ?>
                            Pesanan</span>
                    <?php endif; ?>
                </div>

                <?php if (count($riwayat) > 0): ?>
                    <div class="booking-list">
                        <?php foreach ($riwayat as $row): ?>
                            <div class="booking-item">
                                <div class="booking-icon">
                                    <i class="fas fa-bed"></i>
                                </div>
                                <div class="booking-info">
                                    <span class="booking-id">ID: #<?php echo $row['id']; ?></span>
                                    <h4 class="room-name"><?php echo htmlspecialchars($row['nama_kamar']); ?></h4>
                                    <p style="margin: 0; color: #666;">
                                        <i class="far fa-calendar-alt"></i>
                                        <?php echo date('d M', strtotime($row['tanggal_check_in'])); ?> -
                                        <?php echo date('d M Y', strtotime($row['tanggal_check_out'])); ?>
                                    </p>
                                    <small style="color: #999; text-transform: capitalize;"><?php echo $row['tipe']; ?></small>
                                </div>
                                <div class="booking-meta">
                                    <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                    <div style="font-size: 1.2rem; font-weight: 700; color: #4b2c20; margin: 5px 0;">
                                        Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                                    </div>
                                    <a href="confirmation.php?bookingId=<?php echo $row['id']; ?>" class="btn-detail">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 3rem;">
                        <i class="fas fa-suitcase-rolling" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                        <h3 style="color: #666;">Belum ada riwayat pesanan</h3>
                        <p style="color: #999; margin-bottom: 2rem;">Anda belum melakukan pemesanan apapun.</p>
                        <a href="index.php#rooms"
                            style="background: #c09e5b; color: white; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600;">
                            Mulai Pesan Sekarang
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</section>

<?php require 'includes/footer.php'; ?>