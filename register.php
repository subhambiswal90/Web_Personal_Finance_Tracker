<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require "databaseconnection.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 

    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>
                alert('All fields are required!');
                window.location='index.php';
              </script>";
        exit();
    }

    $check = "SELECT user_id FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        echo "<script>
                alert('Email already registered!');
                window.location='index.php';
              </script>";
        exit();
    }

   
    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {

   
        echo "<script>
                alert('Registration Successful! Now Login.');
                window.location='index.php?page=login';
              </script>";
        exit();

    } else {
        die("Insert Error: " . mysqli_error($conn));
    }
}
?>
