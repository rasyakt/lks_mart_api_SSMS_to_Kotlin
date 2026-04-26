<?php
// C:\laragon\www\lks_mart_api\test_koneksi.php
header('Content-Type: application/json');

$results = [
    "php_version" => PHP_VERSION,
    "drivers_installed" => PDO::getAvailableDrivers(),
    "sqlsrv_extension_loaded" => extension_loaded('sqlsrv'),
    "pdo_sqlsrv_extension_loaded" => extension_loaded('pdo_sqlsrv'),
    "connection_test" => "Not attempted"
];

if (!$results['pdo_sqlsrv_extension_loaded']) {
    $results['connection_test'] = "Gagal: Driver pdo_sqlsrv tidak ditemukan. Pastikan sudah diaktifkan di php.ini Laragon.";
    echo json_encode($results, JSON_PRETTY_PRINT);
    exit;
}

require_once 'config.php';

try {
    $stmt = $conn->query("SELECT name FROM sys.databases WHERE name = 'LksMartDB'");
    $db_exists = $stmt->fetch();
    
    if ($db_exists) {
        $results['connection_test'] = "Berhasil! Koneksi ke SQL Server dan Database LksMartDB sukses.";
    } else {
        $results['connection_test'] = "Koneksi ke Server Berhasil, tetapi Database 'LksMartDB' TIDAK ditemukan.";
    }
} catch (Exception $e) {
    $results['connection_test'] = "Gagal: " . $e->getMessage();
}

echo json_encode($results, JSON_PRETTY_PRINT);
?>
