<?php
session_start();
if(isset($_POST['email'])){
    $email = $_POST['email'];
    
   
    $otp = rand(100000, 999999);
    
    
    $_SESSION['otp'] = $otp;
    $_SESSION['email'] = $email;

  
    $subject = "Your OTP for Password Reset";
    $message = "Your OTP is: $otp";
    $headers = "From: no-reply@finance.com";

    if(mail($email, $subject, $message, $headers)){
        echo "<script>
                alert('OTP sent to your email!');
                window.location.href='verify_otp.php';
              </script>";
    } else {
        // For local testing without email setup
        echo "<script>
                alert('OTP for testing: $otp');
                window.location.href='verify_otp.php';
              </script>";
    }
} else {
    header("Location: forgot_password.html");
}
?>
