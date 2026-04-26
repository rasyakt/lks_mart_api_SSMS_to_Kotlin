<?php
// C:\laragon\www\lks_mart_api\produk_action.php
header('Content-Type: application/json');
require_once 'config.php';

$action = $_POST['action'] ?? '';

try {
    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO tbl_produk (nama, model, kategori, kuantitas, harga, foto_uri) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nama'], $_POST['model'], $_POST['kategori'], 
            $_POST['kuantitas'], $_POST['harga'], $_POST['foto_uri']
        ]);
        echo json_encode(["status" => "success", "message" => "Produk berhasil ditambah"]);
        
    } else if ($action === 'update') {
        $stmt = $conn->prepare("UPDATE tbl_produk SET nama=?, model=?, kategori=?, kuantitas=?, harga=?, foto_uri=? WHERE id=?");
        $stmt->execute([
            $_POST['nama'], $_POST['model'], $_POST['kategori'], 
            $_POST['kuantitas'], $_POST['harga'], $_POST['foto_uri'], $_POST['id']
        ]);
        echo json_encode(["status" => "success", "message" => "Produk berhasil diupdate"]);
        
    } else if ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM tbl_produk WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        echo json_encode(["status" => "success", "message" => "Produk berhasil dihapus"]);
        
    } else {
        echo json_encode(["status" => "error", "message" => "Aksi tidak dikenal"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
