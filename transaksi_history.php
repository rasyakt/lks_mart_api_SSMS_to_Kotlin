<?php
// C:\laragon\www\lks_mart_api\transaksi_history.php
header('Content-Type: application/json');
require_once 'config.php';

$userId = $_GET['user_id'] ?? 0;

try {
    $stmt = $conn->prepare("SELECT * FROM tbl_transaksi WHERE user_id = ? ORDER BY tanggal DESC");
    $stmt->execute([$userId]);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $history
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
