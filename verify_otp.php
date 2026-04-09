<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP | Personal Finance Tracker</title>
    <style>
        body { font-family: Arial; display:flex; justify-content:center; align-items:center; height:100vh; background:#f5f5f5;}
        .box {background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px #ccc; text-align:center; width:300px;}
        input {width:90%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;}
        button {padding:10px 20px; border:none; background:#4CAF50; color:white; border-radius:5px; cursor:pointer;}
        button:hover{background:#45a049;}
    </style>
</head>
<body>
    <div class="box">
        <h2>Verify OTP</h2>
        <form method="POST" action="check_otp.php">
            <input type="number" name="otp" placeholder="Enter OTP" required>
            <button type="submit">Verify OTP</button>
        </form>
    </div>
</body>
</html>
