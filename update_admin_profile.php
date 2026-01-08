<?php
require_once 'config/koneksi.php';

try {
    // Update existing admin user
    $stmt = $pdo->prepare("UPDATE pengguna SET nama_lengkap = ?, email = ?, no_hp = ? WHERE nama_pengguna = 'admin'");
    $stmt->execute(['Administrator System', 'admin@ferdyluxe.com', '081234567890']);

    echo "Admin profile updated successfully!";
} catch (PDOException $e) {
    echo "Error updating admin profile: " . $e->getMessage();
}
?>