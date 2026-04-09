<?php
session_start();
require "databaseconnection.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT username, email, age, photourl FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode([
    "username" => $result['username'],
    "email" => $result['email'],
    "age" => $result['age'],
    "photourl" => $result['photourl']
]);
?>
