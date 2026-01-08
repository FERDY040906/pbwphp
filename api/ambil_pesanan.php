<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Booking ID required']);
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT p.*, k.nama as nama_kamar, k.tipe, k.gambar_utama FROM pesanan p JOIN kamar k ON p.id_kamar = k.id WHERE p.id = ?");
    $stmt->execute([$id]);
    $booking = $stmt->fetch();

    if ($booking) {
        $response = [
            'success' => true,
            'bookingId' => $booking['id'],
            'checkInDate' => $booking['tanggal_check_in'],
            'checkOutDate' => $booking['tanggal_check_out'],
            'guestCount' => 2, // Default, karena kolom jumlah_tamu belum ada di DB aktif
            'roomName' => $booking['nama_kamar'],
            'roomType' => $booking['tipe'],
            'roomImage' => $booking['gambar_utama'],
            'total_harga' => $booking['total_harga'],
            'status' => $booking['status'],
            'customerName' => $booking['nama_pemesan'],
            'customerEmail' => $booking['email_pemesan'],
            'customerPhone' => $booking['no_hp_pemesan'],
            'created_at' => $booking['dibuat_pada']
        ];
        echo json_encode($response);
    } else {
        echo json_encode(['success' => false, 'message' => 'Booking not found']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
