<?php
// include '../db/db.php';

// $nama = $_POST['nama'];
// $email = $_POST['email'];
// $telp = $_POST['telp'];
// $deskripsi = $_POST['deskripsi'];

// $sql = "INSERT INTO Masukan (Nama, Email, No_Telp, Deskripsi) VALUES (?, ?, ?, ?)";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("ssss", $nama, $email, $telp, $deskripsi);

// if ($stmt->execute()) {
//     echo json_encode(["message" => "Masukan berhasil dikirim"]);
// } else {
//     echo json_encode(["error" => $stmt->error]);
// }
include '../db/db.php';

$user_id = $_POST['user_id'];
$deskripsi = $_POST['deskripsi'];

$sql = "INSERT INTO Masukan (User_ID, Deskripsi) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $deskripsi);

if ($stmt->execute()) {
    echo json_encode(["message" => "Masukan berhasil dikirim"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}


?>
