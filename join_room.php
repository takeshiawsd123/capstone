<?php
include "db.php";

$name = $_POST['name'];
$code = $_POST['code'];

$stmt = $conn->prepare("SELECT id FROM rooms WHERE room_code=?");
$stmt->bind_param("s", $code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Room not found";
    exit();
}

$row = $result->fetch_assoc();
$room_id = $row['id'];

$stmt = $conn->prepare("INSERT INTO students (room_id, name) VALUES (?, ?)");
$stmt->bind_param("is", $room_id, $name);
$stmt->execute();

echo "Joined successfully";
?>