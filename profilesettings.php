<?php
session_start();
include "databaseconnection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit();
}

$user_id = $_SESSION['user_id'];


$currentUserQuery = mysqli_query(
    $conn,
    "SELECT username, email, age, password 
     FROM users 
     WHERE user_id='$user_id'"
);

$userData = mysqli_fetch_assoc($currentUserQuery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $age      = mysqli_real_escape_string($conn, trim($_POST['age']));
    $oldpass  = $_POST['oldpass'] ?? '';
    $newpass  = $_POST['newpass'] ?? '';

    $emailCheck = mysqli_query(
        $conn,
        "SELECT user_id FROM users 
         WHERE email='$email' 
         AND user_id != '$user_id'"
    );

    if (mysqli_num_rows($emailCheck) > 0) {
        echo "<script>
                alert('Email already belongs to another account');
                history.back();
              </script>";
        exit();
    }


    if (!empty($newpass)) {
        if ($oldpass !== $userData['password']) {
            echo "<script>
                    alert('confirmation password is incorrect');
                    history.back();
                  </script>";
            exit();
        }
    }


    if (!empty($newpass)) {

        $updateQuery = "
            UPDATE users SET
                username='$username',
                email='$email',
                age='$age',
                password='$newpass',
                modifieddate=NOW()
            WHERE user_id='$user_id'
        ";

    } else {

        $updateQuery = "
            UPDATE users SET
                username='$username',
                email='$email',
                age='$age',
                modifieddate=NOW()
            WHERE user_id='$user_id'
        ";
    }

    mysqli_query($conn, $updateQuery);

    $_SESSION['username'] = $username;
    $_SESSION['email']    = $email;

    echo "<script>
            alert('Profile updated successfully');
            window.location='index.php?page=profile';
          </script>";
    exit();
}
?>
