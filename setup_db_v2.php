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
    echo "<h2>Proses Setup Database V2...</h2>";

    // 1. Add columns to pengguna
    addColumnIfNotExists($pdo, 'pengguna', 'email', 'VARCHAR(100) NOT NULL AFTER nama_pengguna');
    addColumnIfNotExists($pdo, 'pengguna', 'nama_lengkap', 'VARCHAR(100) AFTER email');
    addColumnIfNotExists($pdo, 'pengguna', 'no_hp', 'VARCHAR(20) AFTER nama_lengkap');

    // 2. Modify enum for peran
    try {
        $pdo->exec("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'super_admin', 'user') DEFAULT 'user'");
        echo "Kolom peran berhasil diperbarui (enum updated).<br>";
    } catch (PDOException $e) {
        echo "Info update peran: " . $e->getMessage() . "<br>";
    }

    // 3. Add id_pengguna to pesanan
    addColumnIfNotExists($pdo, 'pesanan', 'id_pengguna', 'INT DEFAULT NULL AFTER id_kamar');

    echo "<h3>Setup V2 Selesai.</h3>";

} catch (PDOException $e) {
    echo "<h1>Error Global: " . $e->getMessage() . "</h1>";
}
?>