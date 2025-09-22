<?php
include '../db/db.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);

$sql = "INSERT INTO Pengguna (Nama, Email, Password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nama, $email, $password);

if ($stmt->execute()) {
    echo json_encode(["message" => "Registrasi berhasil"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>