<?php
session_start();

if(isset($_POST['otp'])){
    $entered_otp = $_POST['otp'];
    if($entered_otp == $_SESSION['otp']){
       
        echo "<script>
                alert('OTP verified successfully!');
                window.location.href='reset_password.php';
              </script>";
    } else {

        echo "<script>
                alert('Incorrect OTP. Try again.');
                window.location.href='verify_otp.php';
              </script>";
    }
} else {
    header("Location: forgot_password.html");
}
?>
