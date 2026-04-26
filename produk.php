<?php
// C:\laragon\www\lks_mart_api\produk.php
header('Content-Type: application/json');
require_once 'config.php';

try {
    $search = $_GET['search'] ?? '';
    if (!empty($search)) {
        $stmt = $conn->prepare("SELECT * FROM tbl_produk WHERE nama LIKE ? OR model LIKE ? OR kategori LIKE ?");
        $stmt->execute(["%$search%", "%$search%", "%$search%"]);
    } else {
        $stmt = $conn->query("SELECT * FROM tbl_produk");
    }
    $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["status" => "success", "data" => $produk]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
