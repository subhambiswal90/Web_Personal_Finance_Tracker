<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile | Personal Finance Tracker</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
<nav class="navbar">
    <div class="logo">Finance Tracker</div>

    <ul class="nav-links">
        <li><a href="dashboard.html">Dashboard</a></li>
        <li><a href="index.php">Logout</a></li>
    </ul>
</nav>

<section class="profile-header">

    <h2><i>Welcome,<i> <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>

    <p class="intro-text">
        Track your income, control expenses, and manage your personal finance smarter.
    </p>
</section>

<section class="zigzag-container">

    <div class="zigzag-row">
        <div class="text-box">
            <h3>📊 Expense Tracking</h3>
            <p>
                Monitor your daily spending and identify where your money goes.
                Simple, fast, and effective.
            </p>
        </div>
        <div class="image-box">
            <img src="expense.png" alt="Expense Tracking">
        </div>
    </div>

    <div class="zigzag-row reverse">
        <div class="image-box">
            <img src="income.png" alt="Income Management">
        </div>
        <div class="text-box">
            <h3>💰 Income Management</h3>
            <p>
                Keep track of all your income sources and understand your cash flow.
            </p>
        </div>
    </div>

    <div class="zigzag-row">
        <div class="text-box">
            <h3>📈 Financial Reports</h3>
            <p>
                Visual reports help you analyze your finances and plan better for the future.
            </p>
        </div>
        <div class="image-box">
            <img src="report.png" alt="Reports">
        </div>
    </div>

</section>

</body>
</html>
