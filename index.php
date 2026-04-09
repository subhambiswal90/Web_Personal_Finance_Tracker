<?php
session_start();

/* ROUTER */
$page = $_GET['page'] ?? 'register';

if ($page === 'profile') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?page=login");
        exit();
    }
    include 'profile.php';
    exit();
}

if ($page === 'login') {
    include 'login.html';
    exit();
}
    
if ($page === 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Personal Finance Tracker</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login">
    <div class="loginboard">
        <h2>Create Account</h2>

        <form id="regForm" action="register.php" method="POST">

            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
            
        </form>

        <p class="text">
            I have an account.
            <a href="index.php?page=login"><u>Login</u></a>
        </p>
    </div>
</div>

</body>
</html>
