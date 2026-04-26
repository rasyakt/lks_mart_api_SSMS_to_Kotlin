<?php
// C:\laragon\www\lks_mart_api\transaksi_save.php
header('Content-Type: application/json');
require_once 'config.php';

// Gunakan path absolut untuk log agar pasti terbuat
$logFile = 'C:/laragon/www/lks_mart_api/transaksi_debug.txt';

function logMe($msg) {
    global $logFile;
    file_put_contents($logFile, date('[H:i:s] ') . $msg . "\n", FILE_APPEND);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['user_id'] ?? 0;
    $totalBayar = $_POST['total_bayar'] ?? 0;
    $items = $_POST['items'] ?? '';

    logMe("--- TRANSAKSI BARU ---");
    logMe("User ID: $userId");
    logMe("Total: $totalBayar");
    logMe("Items JSON: $items");

    if (empty($userId) || empty($items)) {
        logMe("Error: Data tidak lengkap");
        echo json_encode(["status" => "error", "message" => "Data transaksi tidak lengkap"]);
        exit;
    }

    try {
        // Matikan emulasi prepare untuk SQL Server agar lebih akurat
        $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        
        $conn->beginTransaction();
        logMe("Transaction started");

        // 1. Simpan Header Transaksi
        $stmt = $conn->prepare("INSERT INTO [dbo].[tbl_transaksi] (user_id, total_bayar, items, tanggal) VALUES (?, ?, ?, GETDATE())");
        $stmt->execute([$userId, $totalBayar, $items]);
        
        $stmtId = $conn->query("SELECT SCOPE_IDENTITY() AS id");
        $resId = $stmtId->fetch(PDO::FETCH_ASSOC);
        $transaksiId = $resId['id'] ?? 0;
        logMe("Header saved. ID Transaksi: $transaksiId");

        // 2. Update Stok
        $cartItems = json_decode($items, true);
        if (!is_array($cartItems)) {
            throw new Exception("Items is not a valid JSON array");
        }

        foreach ($cartItems as $index => $item) {
            $barangId = $item['barangId'] ?? 0;
            $qty = $item['quantity'] ?? 0;
            
            logMe("Processing Item[$index]: ID=$barangId, Qty=$qty");

            if ($barangId <= 0 || $qty <= 0) {
                logMe("Item[$index] skipped: ID/Qty <= 0");
                continue;
            }

            // Gunakan query yang lebih eksplisit
            $sql = "UPDATE [dbo].[tbl_produk] SET [kuantitas] = [kuantitas] - ? WHERE [id] = ?";
            $stmtStok = $conn->prepare($sql);
            $stmtStok->execute([$qty, $barangId]);
            
            $affected = $stmtStok->rowCount();
            logMe("Item[$index] updated. Affected Rows: $affected");

            if ($affected === 0) {
                // Cek apakah barangnya ada tapi stok 0? Atau ID tidak ada?
                $check = $conn->prepare("SELECT id, kuantitas FROM [dbo].[tbl_produk] WHERE id = ?");
                $check->execute([$barangId]);
                $exists = $check->fetch();
                if (!$exists) {
                    throw new Exception("Produk ID $barangId TIDAK DITEMUKAN di database");
                } else {
                    logMe("Warning: ID $barangId ada (Stok: {$exists['kuantitas']}), tapi 0 rows affected?");
                }
            }
        }

        $conn->commit();
        logMe("Transaction committed successfully");
        logMe("--------------------------\n");

        echo json_encode([
            "status" => "success",
            "message" => "Transaksi berhasil disimpan",
            "data" => ["id" => (int)$transaksiId]
        ]);

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
            logMe("Transaction rolled back due to error");
        }
        logMe("ERROR: " . $e->getMessage());
        logMe("--------------------------\n");
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}
?>
