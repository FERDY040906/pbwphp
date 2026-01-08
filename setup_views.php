<?php
require_once 'config/koneksi.php';

try {
    // View Profil Pengguna (Mencegah akses password)
    $sql1 = "CREATE OR REPLACE VIEW v_profil_pengguna AS
             SELECT id, nama_pengguna, email, nama_lengkap, no_hp, peran, dibuat_pada
             FROM pengguna";
    $pdo->exec($sql1);
    echo "View 'v_profil_pengguna' created successfully.<br>";

    // View Riwayat Pesanan (Menyederhanakan Query Join)
    $sql2 = "CREATE OR REPLACE VIEW v_riwayat_pesanan AS
             SELECT p.*, k.nama as nama_kamar, k.tipe, k.gambar_utama
             FROM pesanan p
             JOIN kamar k ON p.id_kamar = k.id";
    $pdo->exec($sql2);
    echo "View 'v_riwayat_pesanan' created successfully.<br>";

} catch (PDOException $e) {
    echo "Error creating views: " . $e->getMessage();
}
?>