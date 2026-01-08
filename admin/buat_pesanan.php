<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super_admin')) {
    header('Location: ../login.php');
    exit;
}

// Fetch rooms
try {
    $stmt = $pdo->query("SELECT id, nama, tipe, harga FROM kamar ORDER BY tipe, nama");
    $rooms = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error fetching rooms: " . $e->getMessage());
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kamar = $_POST['id_kamar'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if (empty($id_kamar) || empty($check_in) || empty($check_out) || empty($nama)) {
        $error = 'Mohon lengkapi semua field wajib.';
    } else {
        try {
            // Hitung harga
            $stmt = $pdo->prepare("SELECT harga FROM kamar WHERE id = ?");
            $stmt->execute([$id_kamar]);
            $kamar = $stmt->fetch();

            if ($kamar) {
                $tgl1 = new DateTime($check_in);
                $tgl2 = new DateTime($check_out);
                $diff = $tgl1->diff($tgl2);
                $malam = $diff->days;
                if ($malam < 1)
                    $malam = 1;

                $total_harga = $kamar['harga'] * $malam;

                // Tambahan pajak/admin jika perlu (samakan dengan frontend)
                $tax = $total_harga * 0.10;
                $admin_fee = 50000;
                $final_total = $total_harga + $tax + $admin_fee;

                // Insert
                $sql = "INSERT INTO pesanan (id_kamar, nama_pemesan, email_pemesan, no_hp_pemesan, tanggal_check_in, tanggal_check_out, total_harga, status, dibuat_pada) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'dikonfirmasi', NOW())"; // Langsung dikonfirmasi jika admin yang buat

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $id_kamar,
                    $nama,
                    $email,
                    $no_hp,
                    $check_in,
                    $check_out,
                    $final_total
                ]);

                $success = 'Pesanan berhasil dibuat!';
            } else {
                $error = 'Kamar tidak valid.';
            }
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - Admin Ferdyluxe</title>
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
            --danger: #d32f2f;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            display: flex;
            color: #333;
        }

        /* Sidebar - Consistent with Dashboard */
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

        /* Modern Form Styling */
        .card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
            border-top: 5px solid var(--primary);
        }

        .form-section-title {
            color: var(--dark);
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 0.5rem;
            font-family: 'Playfair Display', serif;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.6rem;
            font-weight: 500;
            color: #555;
            font-size: 0.95rem;
        }

        input,
        select {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fcfcfc;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
            background: white;
            outline: none;
            box-shadow: 0 0 0 4px rgba(192, 158, 91, 0.1);
        }

        button.btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(192, 158, 91, 0.3);
        }

        button.btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(192, 158, 91, 0.4);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .alert {
            padding: 1.2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-10px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .mandatory-note {
            font-size: 0.85rem;
            color: #888;
            margin-top: -0.5rem;
            margin-bottom: 1.5rem;
            display: block;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Ferdyluxe</h3>
            <p>Admin Dashboard</p>
        </div>
        <div class="menu">
            <a href="../index.php" target="_blank"
                style="margin-bottom: 2rem; border: 1px solid rgba(255,255,255,0.2);"><i
                    class="fas fa-external-link-alt"></i> Lihat Website</a>
            <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="buat_pesanan.php" class="active"><i class="fas fa-plus-circle"></i> Buat Pesanan</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="header">
            <div>
                <h2>Buat Pesanan Baru</h2>
                <p style="margin: 5px 0 0; color: #888;">Input manual untuk pemesanan via telepon/langsung.</p>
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

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <h3 class="form-section-title">Detail Kamar & Waktu</h3>

                <div class="form-group">
                    <label>Pilih Tipe Kamar / Villa <span style="color:red">*</span></label>
                    <div style="position: relative;">
                        <i class="fas fa-bed" style="position: absolute; left: 15px; top: 18px; color: #999;"></i>
                        <select name="id_kamar" required style="padding-left: 45px;">
                            <option value="">-- Silakan Pilih --</option>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?php echo $r['id']; ?>">
                                    <?php echo htmlspecialchars($r['nama']); ?> (<?php echo ucfirst($r['tipe']); ?>) - Rp
                                    <?php echo number_format($r['harga'], 0, ',', '.'); ?> / malam
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Check-In <span style="color:red">*</span></label>
                        <input type="date" name="check_in" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Check-Out <span style="color:red">*</span></label>
                        <input type="date" name="check_out" required>
                    </div>
                </div>

                <div style="margin: 2rem 0;"></div>

                <h3 class="form-section-title">Informasi Pelanggan</h3>
                <span class="mandatory-note">Pastikan data pelanggan diisi dengan benar untuk notifikasi.</span>

                <div class="form-group">
                    <label>Nama Lengkap <span style="color:red">*</span></label>
                    <input type="text" name="nama" required placeholder="Contoh: Budi Santoso">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Alamat Email <span style="color:red">*</span></label>
                        <input type="email" name="email" required placeholder="email@contoh.com">
                    </div>
                    <div class="form-group">
                        <label>Nomor Handphone <span style="color:red">*</span></label>
                        <input type="text" name="no_hp" required placeholder="0812xxxx (WhatsApp)">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Proses Pesanan
                </button>
            </form>
        </div>
    </div>
</body>

</html>