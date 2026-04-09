<?php
session_start();
require "databaseconnection.php";


if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "Invalid request";
    exit();
}


if (!isset($_SESSION['email'])) {
    echo "Please login first";
    exit();
}

$email = $_SESSION['email'];


$userQuery = "SELECT user_id FROM users WHERE email = '$email'";
$userResult = mysqli_query($conn, $userQuery);

if (!$userResult || mysqli_num_rows($userResult) != 1) {
    echo "User not found";
    exit();
}

$userRow = mysqli_fetch_assoc($userResult);
$user_id = $userRow['user_id'];


$amount = $_POST['amount'];
$source = $_POST['source'];
$note   = $_POST['note'];
$date   = $_POST['date'];

$sql = "INSERT INTO income (user_id, amount, source, note, date)
        VALUES ('$user_id', '$amount', '$source', '$note', '$date')";

if (mysqli_query($conn, $sql)) {
    echo "Income added successfully";
} else {
    echo "Database error: " . mysqli_error($conn);
}
?>
