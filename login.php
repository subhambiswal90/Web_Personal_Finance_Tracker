<?php
session_start();
require "databaseconnection.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php?page=login");
    exit();
}


if (empty($_POST['email']) || empty($_POST['password'])) {
    echo "<script>
            alert('Invalid request');
            window.location='index.php?page=login';
          </script>";
    exit();
}

$email    = mysqli_real_escape_string($conn, trim($_POST['email']));
$password = trim($_POST['password']);


$sql = "SELECT user_id, username, email, password 
        FROM users 
        WHERE email='$email' 
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) === 1) {

    $row = mysqli_fetch_assoc($result);

  
    if ($password === $row['password']) {

        $_SESSION['user_id']  = $row['user_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];

        session_regenerate_id(true);

        
        header("Location: index.php?page=profile");
        exit();

    } else {
        echo "<script>
                alert('Invalid Password');
                window.location='index.php?page=login';
              </script>";
        exit();
    }

} else {
    echo "<script>
            alert('Email not registered');
            window.location='index.php?page=login';
          </script>";
    exit();
}
?>
