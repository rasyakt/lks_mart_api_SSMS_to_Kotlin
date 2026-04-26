<?php
// C:\laragon\www\lks_mart_api\barang.php
header('Content-Type: application/json');
require_once 'config.php';

try {
    $search = $_GET['search'] ?? '';
    
    // Kita arahkan ke tbl_produk agar data sinkron
    // Alias digunakan agar DTO di Android tidak perlu diubah
    if (!empty($search)) {
        $stmt = $conn->prepare("SELECT id, nama as nama_barang, harga, kuantitas as stok, foto_uri as gambar 
                                FROM tbl_produk 
                                WHERE nama LIKE ?");
        $stmt->execute(["%$search%"]);
    } else {
        $stmt = $conn->query("SELECT id, nama as nama_barang, harga, kuantitas as stok, foto_uri as gambar 
                              FROM tbl_produk");
    }
    
    $barang = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        "status" => "success",
        "data" => $barang
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
