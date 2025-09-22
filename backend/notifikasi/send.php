<?php
include '../db/db.php';

$user_id = $_POST['user_id'];
$pesan = $_POST['pesan'];
$tanggal = $_POST['tanggal'];
$status = $_POST['status'];

$sql = "INSERT INTO Notifikasi (User_ID, Pesan, Tanggal_kirim, Status) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isss", $user_id, $pesan, $tanggal, $status);

if ($stmt->execute()) {
    echo json_encode(["message" => "Notifikasi dikirim"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>