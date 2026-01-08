<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';

try {
    // Ambil data dari tabel kamar
    $stmt = $pdo->prepare("SELECT * FROM kamar");
    $stmt->execute();
    $kamars = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format data agar sesuai dengan yang diharapkan script.js
    // script.js membutuhkan 'searchData' (array) dan 'detailPageData' (object keyed by id)

    $searchData = [];
    $detailPageData = [];

    foreach ($kamars as $kamar) {
        // Decode JSON columns
        $fitur = json_decode($kamar['fitur_json'], true);
        $gambar = json_decode($kamar['gambar_json'], true);
        $fasilitas = json_decode($kamar['fasilitas_json'], true);

        // Buat item untuk searchData (Ringkasan)
        // Note: fitur di searchData aslinya string array, tapi di DB kita simpan object array (icon, text)
        // Kita perlu mapping fitur_json ke array string untuk searchData agar kompatibel jika script.js mengharapkan string
        // Cek script.js: item.features.some(feature => feature.toLowerCase().includes(searchTerm))
        // Jadi script.js mengharapkan array of strings di searchData.

        $featuresList = [];
        if (is_array($fitur)) {
            foreach ($fitur as $f) {
                $featuresList[] = $f['text']; // Ambil teksnya saja
            }
        }

        $searchItem = [
            'type' => $kamar['tipe'],
            'id' => $kamar['id'],
            'name' => $kamar['nama'],
            'price' => (float) $kamar['harga'],
            'img' => $kamar['gambar_utama'],
            'description' => $kamar['deskripsi'],
            'features' => $featuresList, // Array string
            'rating' => (float) $kamar['rating']
        ];
        $searchData[] = $searchItem;

        // Buat item untuk detailPageData (Detail Lengkap)
        $detailPageData[$kamar['id']] = [
            'name' => $kamar['nama'],
            'price' => (float) $kamar['harga'],
            'images' => $gambar,
            'description' => $kamar['deskripsi'],
            'rating' => (float) $kamar['rating'],
            'features' => $fitur, // Array object {icon, text}
            'facilities' => $fasilitas
        ];
    }

    echo json_encode([
        'searchData' => $searchData,
        'detailPageData' => $detailPageData
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>