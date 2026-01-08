<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super_admin')) {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Validasi status
    $allowed_status = ['dikonfirmasi', 'ditolak', 'dibatalkan', 'menunggu', 'paid', 'completed'];
    if (in_array($status, $allowed_status)) {
        try {
            $stmt = $pdo->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
        } catch (PDOException $e) {
            // Log error
        }
    }
}

header('Location: dashboard.php');
exit;
