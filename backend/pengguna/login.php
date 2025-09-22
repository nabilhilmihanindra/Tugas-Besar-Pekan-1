<?php
session_start();
require_once '../db/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM pengguna WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['User_ID'] = $user['User_ID'];

            echo json_encode([
                "success" => true,
                "user" => [
                    "nama" => $user['nama'],
                    "role" => $user['role'],
                    "user_id" => $user['User_ID']
                ],
                "redirect" => $user['role'] === 'admin' ? "../FINAL_PRESENTASI/datalaporan.html" : "../home.html"
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Password salah"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Email tidak ditemukan"]);
    }

    $stmt->close();
}
$conn->close();
?>
