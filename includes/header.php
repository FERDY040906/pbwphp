<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FERDYLUXE - Pemesanan Hotel & Villa Mewah</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Adjust path if in subfolder, but for now assuming root -->
    <link rel="stylesheet" href="styles.css">

    <script>
        // Menyuntikkan data sesi pengguna ke JavaScript (Indonesia)
        // Pastikan data JSON valid dan aman
        window.currentUser = <?php echo isset($_SESSION['user_id']) ? json_encode([
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['nama_lengkap'] ?? '',
            'email' => $_SESSION['email'] ?? '',
            'phone' => $_SESSION['no_hp'] ?? ''
        ]) : 'null'; ?>;
    </script>
</head>

<body>
    <!-- Header & Navigation -->
    <header class="main-header">
        <nav class="navbar">
            <h1 class="logo">FERDYLUXE</h1>
            <ul class="nav-links">
                <!-- Links need to be absolute or relative to root to work from subpages if moved later -->
                <li><a href="index.php#hero">Beranda</a></li>
                <li><a href="index.php#about">Tentang Kami</a></li>
                <li><a href="index.php#rooms">Kamar</a></li>
                <li><a href="index.php#villas">Villa</a></li>
                <li><a href="index.php#gallery">Fasilitas</a></li>
                <li><a href="index.php#booking-contact">Pesan</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>

                    <li class="dropdown">
                        <a href="profile.php" style="color: #c09e5b;">
                            <i class="fas fa-user-circle"></i> Profil <i class="fas fa-chevron-down"
                                style="font-size: 0.7rem; margin-left: 5px;"></i>
                        </a>
                        <div class="dropdown-content">
                            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'super_admin')): ?>
                                <a href="admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard Admin</a>
                            <?php endif; ?>
                            <a href="profile.php"><i class="fas fa-user"></i> Akun Saya</a>
                            <a href="profile.php#history"><i class="fas fa-history"></i> Riwayat Pesanan</a>
                            <div style="border-top: 1px solid #eee; margin: 5px 0;"></div>
                            <a href="logout.php" style="color: #dc3545 !important;"><i class="fas fa-sign-out-alt"
                                    style="color: #dc3545;"></i> Keluar</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="login.php" style="color: #c09e5b;"><i class="fas fa-sign-in-alt"></i> Masuk</a></li>
                <?php endif; ?>
                <li>
                    <button class="search-toggle" id="searchToggle" aria-label="Toggle search">
                        <i class="fas fa-search"></i>
                    </button>
                </li>
            </ul>
        </nav>
    </header>