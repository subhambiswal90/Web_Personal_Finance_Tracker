<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | Personal Finance Tracker</title>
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
        <h2>Reset Password</h2>
        <form method="POST" action="update_password.php">
            <input type="password" name="password" placeholder="New Password (6 letters)" minlength="6" maxlength="6" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password (6 letters)" minlength="6" maxlength="6" required>
            <button type="submit">Update Password</button>
        </form>
    </div>
</body>
</html>
