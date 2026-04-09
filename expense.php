<?php
session_start();
require "databaseconnection.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request");
}

if (!isset($_SESSION['email'])) {
    exit("Please login first");
}

$email = $_SESSION['email'];

$userQuery = "SELECT user_id FROM users WHERE email = '$email'";
$userResult = mysqli_query($conn, $userQuery);

if (!$userResult || mysqli_num_rows($userResult) == 0) {
    exit("User not found");
}

$userRow = mysqli_fetch_assoc($userResult);
$user_id = $userRow['user_id'];

// Get form data
$amount = $_POST['amount'];
$category = $_POST['category'];
$payment_method = $_POST['payment_method'];
$date = $_POST['date'];
$note = $_POST['note'];

$sql = "INSERT INTO expense (user_id, amount, category, payment_method, date, note)
        VALUES ('$user_id', '$amount', '$category', '$payment_method', '$date', '$note')";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Expense submitted successfully');
            window.location.href = 'expence.html';
          </script>";
    exit();
} else {
    echo "<script>
            alert('Error while submitting expense');
            window.history.back();
          </script>";
}
?>
