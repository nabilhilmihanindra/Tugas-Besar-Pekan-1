<?php
// include '../db/db.php';

// $result = $conn->query("SELECT * FROM Laporan");

// $data = [];
// while ($row = $result->fetch_assoc()) {
//     $data[] = $row;
// }

// echo json_encode($data);
include '../db/db.php';

$user_id = $_GET['user_id'];

$sql = "SELECT * FROM Laporan WHERE User_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>