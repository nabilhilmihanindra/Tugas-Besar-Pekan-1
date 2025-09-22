<?php
include '../db/db.php';

$sql = "SELECT L.*, P.Nama, P.Email 
        FROM Laporan L 
        JOIN Pengguna P ON L.User_ID = P.User_ID
        ORDER BY L.Tanggal_kejadian DESC";
        
$result = $conn->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
