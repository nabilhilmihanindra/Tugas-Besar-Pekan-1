<?php
include '../db/db.php';

$laporan_id = $_POST['laporan_id'];
$status = $_POST['status'];

$sql = "UPDATE Laporan SET Status_laporan = ? WHERE Laporan_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $laporan_id);

if ($stmt->execute()) {
    echo json_encode(["message" => "Status laporan berhasil diperbarui"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>