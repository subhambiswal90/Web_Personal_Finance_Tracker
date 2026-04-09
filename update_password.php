<?php
session_start();
if(isset($_POST['password']) && isset($_POST['confirm_password'])){
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password !== $confirm){
        echo "<script>
                alert('Passwords do not match!');
                window.location.href='reset_password.php';
              </script>";
        exit;
    }

    $email = $_SESSION['email'];


    $conn = new mysqli('localhost', 'root', '', 'tracker');

    if($conn->connect_error){
        die("Connection failed: ".$conn->connect_error);
    }


    $sql = "UPDATE users SET password='$password' WHERE email='$email'";

    if($conn->query($sql) === TRUE){
        echo "<script>
                alert('Password updated successfully!');
                window.location.href='login.php';
              </script>";
    } else {
        echo "Error updating password: " . $conn->error;
    }

    $conn->close();
} else {
    header("Location: forgot_password.html");
}
?>
