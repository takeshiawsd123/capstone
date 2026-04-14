<?php
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Invalid";
    exit();
}

$user = $result->fetch_assoc();

if (password_verify($password, $user['password'])) {
    echo "Success";
} else {
    echo "Invalid";
}
?>