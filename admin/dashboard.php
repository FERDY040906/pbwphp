<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super_admin')) {
    header('Location: ../login.php');
    exit;
}

// Stats
$stats = [
    'total' => 0,
    'pending' => 0,
    'confirmed' => 0,
    'revenue' => 0
];

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM pesanan");
    $stats['total'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'menunggu'");
    $stats['pending'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status IN ('dikonfirmasi', 'paid', 'completed')");
    $stats['confirmed'] = $stmt->fetchColumn();

    // Revenue Calculation (Confirmed, Paid, Completed)
    $stmt = $pdo->query("SELECT SUM(total_harga) FROM pesanan WHERE status IN ('dikonfirmasi', 'paid', 'completed')");
    $stats['revenue'] = $stmt->fetchColumn() ?: 0;

    // Build Query
    // Build Query using View
    $sql = "SELECT * FROM v_riwayat_pesanan p WHERE 1=1";
    $params = [];

    // Filter Status
    if (!empty($_GET['status'])) {
        $status_filter = $_GET['status'];
        $sql .= " AND p.status = ?";
        $params[] = $status_filter;
    }

    // Search
    if (!empty($_GET['q'])) {
        $search = $_GET['q'];
        $sql .= " AND (p.nama_pemesan LIKE ? OR p.no_hp_pemesan LIKE ? OR p.id LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $sql .= " ORDER BY p.dibuat_pada DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $pesanan = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ferdyluxe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #c09e5b;
            --primary-dark: #a38548;
            --dark: #2c1a12;
            --light: #f8f5f1;
            --white: #ffffff;
            --gray: #666666;
            --success: #2e7d32;
            --warning: #f57f17;
            --danger: #d32f2f;
            --info: #0288d1;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            display: flex;
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--dark) 0%, #1a0f0a 100%);
            color: white;
            min-height: 100vh;
            padding: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h3 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.7;
            margin: 5px 0 0;
            font-weight: 300;
        }

        .menu {
            padding: 1.5rem 1rem;
            flex: 1;
        }

        .menu a {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .menu a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(192, 158, 91, 0.15);
            color: var(--primary);
            transform: translateX(5px);
        }

        .menu a.active {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(192, 158, 91, 0.3);
        }

        /* Content */
        .content {
            flex: 1;
            padding: 2rem;
            margin-left: 260px;
            /* Offset for fixed sidebar */
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
        }

        .header h2 {
            font-family: 'Playfair Display', serif;
            margin: 0;
            color: var(--dark);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.primary {
            border-bottom-color: var(--primary);
        }

        .stat-card.warning {
            border-bottom-color: var(--warning);
        }

        .stat-card.success {
            border-bottom-color: var(--success);
        }

        .stat-card.info {
            border-bottom-color: var(--info);
        }

        .stat-info h4 {
            margin: 0;
            color: #888;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .stat-info p {
            margin: 0.8rem 0 0;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
            font-family: 'Playfair Display', serif;
        }

        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.15;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .stat-card.primary .stat-icon {
            background: var(--primary);
            color: var(--primary);
        }

        .stat-card.warning .stat-icon {
            background: var(--warning);
            color: var(--warning);
        }

        .stat-card.success .stat-icon {
            background: var(--success);
            color: var(--success);
        }

        .stat-card.info .stat-icon {
            background: var(--info);
            color: var(--info);
        }

        /* Filter Section */
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        input,
        select {
            padding: 0.8rem 1rem;
            border: 1px solid #eee;
            border-radius: 8px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.3s;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
        }

        .btn-filter,
        .btn-reset,
        .btn-action {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-filter {
            background: var(--dark);
            color: white;
        }

        .btn-filter:hover {
            background: #000;
        }

        .btn-reset {
            background: #f0f0f0;
            color: #555;
        }

        .btn-reset:hover {
            background: #e0e0e0;
        }

        .btn-add {
            background: var(--primary);
            color: white;
            margin-left: auto;
        }

        .btn-add:hover {
            background: var(--primary-dark);
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
        }

        .table-header h3 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            color: var(--dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1.2rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid #f5f5f5;
        }

        th {
            background: #fafafa;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #fcfcfc;
        }

        /* Status Badges */
        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }

        .status-menunggu {
            background: rgba(245, 127, 23, 0.1);
            color: var(--warning);
            border: 1px solid rgba(245, 127, 23, 0.2);
        }

        .status-dikonfirmasi {
            background: rgba(46, 125, 50, 0.1);
            color: var(--success);
            border: 1px solid rgba(46, 125, 50, 0.2);
        }

        .status-paid {
            background: rgba(46, 125, 50, 0.1);
            color: var(--success);
            border: 1px solid rgba(46, 125, 50, 0.2);
        }

        .status-completed {
            background: rgba(2, 136, 209, 0.1);
            color: var(--info);
            border: 1px solid rgba(2, 136, 209, 0.2);
        }

        .status-ditolak {
            background: rgba(211, 47, 47, 0.1);
            color: var(--danger);
            border: 1px solid rgba(211, 47, 47, 0.2);
        }

        .status-dibatalkan {
            background: #eee;
            color: #777;
            border: 1px solid #ddd;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            transition: transform 0.2s;
            font-size: 0.9rem;
        }

        .btn-icon:hover {
            transform: scale(1.1);
        }

        .btn-icon.confirm {
            background: var(--success);
        }

        .btn-icon.reject {
            background: var(--danger);
        }

        .guest-info strong {
            color: var(--dark);
            font-weight: 600;
        }

        .guest-info small {
            color: #888;
        }

        .booking-id {
            font-family: monospace;
            background: #f5f5f5;
            padding: 2px 6px;
            border-radius: 4px;
            color: #555;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }

            .content {
                margin-left: 0;
            }

            /* Add toggle button logic if needed, but for now desktop focus */
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Ferdyluxe</h3>
            <p>Admin Dashboard</p>
        </div>
        <div class="menu">
            <a href="../index.php" target="_blank"
                style="margin-bottom: 2rem; border: 1px solid rgba(255,255,255,0.2);"><i
                    class="fas fa-external-link-alt"></i> Lihat Website</a>
            <a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="buat_pesanan.php"><i class="fas fa-plus-circle"></i> Buat Pesanan</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="content">
        <div class="header">
            <div>
                <h2>Dashboard</h2>
                <p style="margin: 5px 0 0; color: #888;">Selamat datang kembali di panel admin.</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></strong><br>
                    <small style="color: #888;">Administrator</small>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-info">
                    <h4>Total Pendapatan</h4>
                    <p>Rp <?php echo number_format($stats['revenue'], 0, ',', '.'); ?></p>
                </div>
                <div class="stat-icon"><i class="fas fa-coins"></i></div>
            </div>

            <div class="stat-card info">
                <div class="stat-info">
                    <h4>Total Pesanan</h4>
                    <p><?php echo $stats['total']; ?></p>
                </div>
                <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
            </div>

            <div class="stat-card warning">
                <div class="stat-info">
                    <h4>Perlu Konfirmasi</h4>
                    <p><?php echo $stats['pending']; ?></p>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>

            <div class="stat-card success">
                <div class="stat-info">
                    <h4>Sukses Booked</h4>
                    <p><?php echo $stats['confirmed']; ?></p>
                </div>
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>


        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" style="display: flex; gap: 10px; flex: 1; flex-wrap: wrap;">
                <input type="text" name="q" placeholder="Cari ID, Nama, atau No HP..."
                    values="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>" style="flex: 1; min-width: 200px;">

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="menunggu" <?php echo (($_GET['status'] ?? '') == 'menunggu') ? 'selected' : ''; ?>>
                        Menunggu</option>
                    <option value="dikonfirmasi" <?php echo (($_GET['status'] ?? '') == 'dikonfirmasi') ? 'selected' : ''; ?>>Dikonfirmasi</option>
                    <option value="paid" <?php echo (($_GET['status'] ?? '') == 'paid') ? 'selected' : ''; ?>>Paid (Lunas)
                    </option>
                    <option value="completed" <?php echo (($_GET['status'] ?? '') == 'completed') ? 'selected' : ''; ?>>
                        Completed</option>
                    <option value="ditolak" <?php echo (($_GET['status'] ?? '') == 'ditolak') ? 'selected' : ''; ?>>
                        Ditolak</option>
                    <option value="dibatalkan" <?php echo (($_GET['status'] ?? '') == 'dibatalkan') ? 'selected' : ''; ?>>
                        Dibatalkan</option>
                </select>

                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Filter
                </button>

                <?php if (!empty($_GET['q']) || !empty($_GET['status'])): ?>
                    <a href="dashboard.php" class="btn-reset"><i class="fas fa-undo"></i> Reset</a>
                <?php endif; ?>
            </form>

            <a href="buat_pesanan.php" class="btn-action btn-add">
                <i class="fas fa-plus"></i> Tambah Pesanan
            </a>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3>Daftar Pesanan Terbaru</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID Booking</th>
                        <th>Tamu / Kontak</th>
                        <th>Kamar</th>
                        <th>Jadwal</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pesanan) > 0): ?>
                        <?php foreach ($pesanan as $p): ?>
                            <tr>
                                <td><span class="booking-id">#<?php echo $p['id']; ?></span></td>
                                <td class="guest-info">
                                    <strong><?php echo htmlspecialchars($p['nama_pemesan']); ?></strong><br>
                                    <small><i class="fas fa-phone-alt"></i>
                                        <?php echo htmlspecialchars($p['no_hp_pemesan']); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($p['nama_kamar']); ?><br>
                                    <small style="color: #999;"><?php echo ucfirst($p['tipe']); ?></small>
                                </td>
                                <td>
                                    <?php echo date('d M', strtotime($p['tanggal_check_in'])); ?> -
                                    <?php echo date('d M Y', strtotime($p['tanggal_check_out'])); ?>
                                </td>
                                <td style="font-weight: 600; color: var(--dark);">
                                    Rp <?php echo number_format($p['total_harga'], 0, ',', '.'); ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $p['status']; ?>">
                                        <?php echo ucfirst($p['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($p['status'] == 'menunggu'): ?>
                                            <a href="ubah_status.php?id=<?php echo $p['id']; ?>&status=dikonfirmasi"
                                                class="btn-icon confirm" title="Konfirmasi Pesanan"
                                                onclick="return confirm('Konfirmasi pesanan ini?')"><i class="fas fa-check"></i></a>
                                            <a href="ubah_status.php?id=<?php echo $p['id']; ?>&status=ditolak"
                                                class="btn-icon reject" title="Tolak Pesanan"
                                                onclick="return confirm('Tolak pesanan ini?')"><i class="fas fa-times"></i></a>
                                        <?php elseif ($p['status'] == 'dikonfirmasi' || $p['status'] == 'paid'): ?>
                                            <a href="ubah_status.php?id=<?php echo $p['id']; ?>&status=completed"
                                                class="btn-icon confirm" style="background: var(--info);" title="Selesaikan Pesanan"
                                                onclick="return confirm('Tandai pesanan selesai?')"><i
                                                    class="fas fa-flag-checkered"></i></a>
                                        <?php else: ?>
                                            <span style="color: #ccc;">-</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem; color: #888;">
                                <i class="fas fa-box-open"
                                    style="font-size: 2rem; opacity: 0.3; margin-bottom: 10px;"></i><br>
                                Belum ada data pesanan yang ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>