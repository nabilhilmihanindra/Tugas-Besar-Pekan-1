<?php
include '../db/db.php';

$laporan_id = $_POST['laporan_id'];
$instansi_id = $_POST['instansi_id'];
$tanggal = $_POST['tanggal'];
$status = $_POST['status'];
$catatan = $_POST['catatan'];

$sql = "INSERT INTO Tindak_Lanjut (Laporan_ID, Instansi_ID, Tanggal_tindak_lanjut, Status_penyelesaian, Catatan_petugas)
VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iisss", $laporan_id, $instansi_id, $tanggal, $status, $catatan);

if ($stmt->execute()) {
    echo json_encode(["message" => "Tindak lanjut berhasil ditambahkan"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>