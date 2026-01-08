<?php
require_once 'config/koneksi.php';

function addColumnIfNotExists($pdo, $table, $column, $definition)
{
    try {
        $check = $pdo->query("SHOW COLUMNS FROM $table LIKE '$column'");
        if ($check->rowCount() > 0) {
            echo "Kolom $column sudah ada di tabel $table.<br>";
            return;
        }

        $pdo->exec("ALTER TABLE $table ADD COLUMN $column $definition");
        echo "Kolom $column berhasil ditambahkan ke $table.<br>";
    } catch (PDOException $e) {
        echo "Gagal check/add kolom $column: " . $e->getMessage() . "<br>";
    }
}

try {
    echo "<h2>Proses Setup Database...</h2>";

    // 1. Add columns to pengguna
    // email
    addColumnIfNotExists($pdo, 'pengguna', 'email', 'VARCHAR(100) NOT NULL AFTER nama_pengguna');

    // nama_lengkap
    addColumnIfNotExists($pdo, 'pengguna', 'nama_lengkap', 'VARCHAR(100) AFTER email');

    // no_hp
    addColumnIfNotExists($pdo, 'pengguna', 'no_hp', 'VARCHAR(20) AFTER nama_lengkap');

    // 2. Modify enum for peran
    try {
        // We can't easily check enum values in SQL standard way without parsing info schema, 
        // but re-running modify enum is usually safe if syntax is correct.
        $pdo->exec("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'super_admin', 'user') DEFAULT 'user'");
        echo "Kolom peran berhasil diperbarui (enum updated).<br>";
    } catch (PDOException $e) {
        echo "Info update peran: " . $e->getMessage() . "<br>";
    }

    // 3. Add id_pengguna to pesanan
    addColumnIfNotExists($pdo, 'pesanan', 'id_pengguna', 'INT DEFAULT NULL AFTER id_kamar');

    // 3b. Add jumlah_tamu to pesanan
    addColumnIfNotExists($pdo, 'pesanan', 'jumlah_tamu', 'INT DEFAULT 2 AFTER no_hp_pemesan');

    // 4. Perbarui status enum di pesanan (tambah 'paid', 'completed')
    try {
        $pdo->exec("ALTER TABLE pesanan MODIFY COLUMN status ENUM('menunggu', 'dikonfirmasi', 'ditolak', 'dibatalkan', 'paid', 'completed') DEFAULT 'menunggu'");
        echo "Kolom status pesanan berhasil diperbarui (enum updated).<br>";
    } catch (PDOException $e) {
        echo "Info update status pesanan: " . $e->getMessage() . "<br>";
    }

    echo "<h3>Setup Selesai.</h3>";
    echo "<p><a href='index.php'>Kembali ke Home</a></p>";

} catch (PDOException $e) {
    echo "<h1>Error Global: " . $e->getMessage() . "</h1>";
}
?>