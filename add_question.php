<?php
include "db.php";

$code = $_POST['room_code'];
$q = $_POST['question'];
$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$d = $_POST['d'];
$correct = $_POST['correct'];

if (!$q || !$a || !$b || !$c || !$d || !$correct) {
    echo "Missing fields";
    exit();
}

// Get room safely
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

// Insert safely
$stmt = $conn->prepare("INSERT INTO questions 
(room_id, question, option_a, option_b, option_c, option_d, correct_answer)
VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("issssss", $room_id, $q, $a, $b, $c, $d, $correct);

if ($stmt->execute()) {
    echo "Success";
} else {
    echo "Error";
}
?>