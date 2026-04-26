<?php
// C:\laragon\www\lks_mart_api\config.php

$serverName = "HYPE\SQLEXPRESS"; 
$database = "LksMartDB";
$uid = "sa"; // Silakan isi username SQL Server Anda
$pwd = "12345"; // Silakan isi password SQL Server Anda

try {
    // Koneksi menggunakan PDO SQLSRV
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", $uid, $pwd);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    header('Content-Type: application/json');
    die(json_encode([
        "status" => "error", 
        "message" => "Koneksi Gagal: " . $e->getMessage()
    ]));
}
?>
