<?php
include "db.php";

$name = $_POST['name'];
$code = substr(str_shuffle("ABC123XYZ"), 0, 5);

$stmt = $conn->prepare("INSERT INTO rooms (room_code, teacher_name) VALUES (?, ?)");
$stmt->bind_param("ss", $code, $name);
$stmt->execute();

echo $code;
?>