<?php
include "db.php";

$code = $_GET['code'];

$getRoom = $conn->query("SELECT id FROM rooms WHERE room_code='$code'");

if ($getRoom->num_rows == 0) {
    echo json_encode([]);
    exit();
}

$row = $getRoom->fetch_assoc();
$room_id = $row['id'];

$result = $conn->query("SELECT * FROM questions WHERE room_id='$room_id'");

$data = [];

while ($r = $result->fetch_assoc()) {
    $data[] = $r;
}

echo json_encode($data);
?>