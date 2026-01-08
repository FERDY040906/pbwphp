<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Ambil data JSON
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit;
}

// Validasi input
$required_fields = ['roomType', 'checkInDate', 'checkOutDate', 'customerName', 'customerEmail', 'customerPhone', 'guestCount'];
foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => "Field $field is required"]);
        exit;
    }
}

$id_kamar = $data['roomType'];
$check_in = $data['checkInDate'];
$check_out = $data['checkOutDate'];
$nama = $data['customerName'];
$email = $data['customerEmail'];
$no_hp = $data['customerPhone'];
$guests = isset($data['guestCount']) ? $data['guestCount'] : 2;

try {
    // 1. Ambil harga kamar
    $stmt = $pdo->prepare("SELECT harga FROM kamar WHERE id = ?");
    $stmt->execute([$id_kamar]);
    $kamar = $stmt->fetch();

    if (!$kamar) {
        echo json_encode(['success' => false, 'message' => 'Kamar tidak ditemukan']);
        exit;
    }

    $harga_per_malam = $kamar['harga'];

    // 2. Hitung total harga
    $tgl1 = new DateTime($check_in);
    $tgl2 = new DateTime($check_out);
    $diff = $tgl1->diff($tgl2);
    $malam = $diff->days;

    if ($malam < 1)
        $malam = 1;

    $total_harga = $harga_per_malam * $malam;

    // Tambahkan pajak (jika ada, misal 10%) dan biaya admin
    // Sesuai logika frontend: Subtotal + Tax 10% + 50.000 Admin
    $tax = $total_harga * 0.10;
    $admin_fee = 50000;
    $final_total = $total_harga + $tax + $admin_fee;

    // 3. Simpan ke database
    session_start();
    $id_pengguna = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    $sql = "INSERT INTO pesanan (id_kamar, id_pengguna, nama_pemesan, email_pemesan, no_hp_pemesan, tanggal_check_in, tanggal_check_out, total_harga, status, dibuat_pada) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'menunggu', NOW())";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $id_kamar,
        $id_pengguna,
        $nama,
        $email,
        $no_hp,
        $check_in,
        $check_out,
        $final_total
    ]);

    $booking_id = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Pemesanan berhasil',
        'bookingId' => $booking_id,
        'amount' => $final_total
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
