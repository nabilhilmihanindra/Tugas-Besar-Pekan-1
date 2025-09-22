<?php
include '../db/db.php';

$sql = "SELECT M.*, P.Nama, P.Email 
        FROM Masukan M 
        JOIN Pengguna P ON M.User_ID = P.User_ID
        ORDER BY M.Tanggal DESC";

$result = $conn->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
