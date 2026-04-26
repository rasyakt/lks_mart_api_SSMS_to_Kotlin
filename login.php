<?php
// C:\laragon\www\lks_mart_api\login.php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Username dan password harus diisi"]);
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT id, nama, username FROM tbl_user WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode([
                "status" => "success",
                "message" => "Login Berhasil",
                "data" => $user
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Username atau password salah"]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}
?>
