<?php
session_start();
require "databaseconnection.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$userSql = "SELECT user_id FROM users WHERE email = '$email'";
$userRes = mysqli_query($conn, $userSql);

if (!$userRes || mysqli_num_rows($userRes) !== 1) {
    die("User not found.");
}

$userRow = mysqli_fetch_assoc($userRes);
$user_id = $userRow['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    $month    = $_POST['month']    ?? '';
    $year     = $_POST['year']     ?? '';
    $category = $_POST['category'] ?? '';

    $where = "WHERE user_id = '$user_id'";

    if (!empty($month) && !empty($year)) {
        $where .= " AND MONTH(date) = '$month' AND YEAR(date) = '$year'";
    }

    if (!empty($category)) {
        $where .= " AND category LIKE '%$category%'";
    }

    $expenseSql = "SELECT date, category, amount FROM expense $where ORDER BY date DESC";
    $expenseRes = mysqli_query($conn, $expenseSql);

    $expenses = [];
    $total_expense = 0;

    while ($row = mysqli_fetch_assoc($expenseRes)) {
        $expenses[] = $row;
        $total_expense += (float)$row['amount'];
    }

    $incomeSql = "SELECT IFNULL(SUM(amount), 0) AS total FROM income WHERE user_id = '$user_id'";
    $incomeRes = mysqli_query($conn, $incomeSql);
    $incomeRow = mysqli_fetch_assoc($incomeRes);
    $total_income = (float)$incomeRow['total'];

    header('Content-Type: application/json');
    echo json_encode([
        "total_income"  => $total_income,
        "total_expense" => $total_expense,
        "savings"       => $total_income - $total_expense,
        "expenses"      => $expenses
    ]);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Report | Personal Finance Tracker</title>
    <link rel="stylesheet" href="expensereport.css">
</head>
<body>


<nav class="navbar">
    <div class="logo">
        <h3>Personal Finance Tracker</h3>
    </div>
    <ul class="nav-links">
        <a href="index.php?page=profile">Profile</a>
        <li><a href="dashboard.html">Dashboard</a></li>
        <li><a href="income.html">Add Income</a></li>
        <li><a href="expence.html">Add Expense</a></li>
        <li><a href="profilesettings.html">Profile Settings</a></li>
    </ul>
</nav>

<div class="formbox">
    <div class="formcard">
        <div class="formheader">
            <h3>Expense Report</h3>
        </div>

       
        <div class="filter">
            <select id="filterMonth">
                <option value="">Select Month</option>
                <?php
                $months = [
                    1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
                    7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'
                ];
                foreach($months as $num => $name){
                    echo "<option value='$num'>$name</option>";
                }
                ?>
            </select>

            <input type="number" id="filterYear" placeholder="Enter Year" min="2000" max="2100">
            <input type="text" id="category" placeholder="Enter Category">
            <button type="button" onclick="filterReport()">Apply Filter</button>
        </div>

      
        <div class="summary-boxes">
            <div class="income">
                <h4>Total Income</h4>
                <p id="totalIncome">₹0</p>
            </div>

            <div class="expense">
                <h4>Total Expenses</h4>
                <p id="totalExpense">₹0</p>
            </div>

            <div class="savings">
                <h4>Total Savings</h4>
                <p id="totalSavings">₹0</p>
            </div>
        </div>

        <div class="report" id="report">
            <h3>Expense Report</h3>
            <table id="expenseTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                   
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterReport() {
    const month = document.getElementById('filterMonth').value;
    const year = document.getElementById('filterYear').value;
    const category = document.getElementById('category').value;

    const formData = new FormData();
    formData.append('ajax', 1);
    formData.append('month', month);
    formData.append('year', year);
    formData.append('category', category);

    fetch('', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            document.getElementById('totalIncome').innerText = '₹' + data.total_income;
            document.getElementById('totalExpense').innerText = '₹' + data.total_expense;
            document.getElementById('totalSavings').innerText = '₹' + data.savings;

            const tbody = document.querySelector('#expenseTable tbody');
            tbody.innerHTML = '';
            if (data.expenses.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3">No transactions found.</td></tr>';
            } else {
                data.expenses.forEach(exp => {
                    const row = `<tr>
                        <td>${exp.date}</td>
                        <td>${exp.category}</td>
                        <td>₹${exp.amount}</td>
                    </tr>`;
                    tbody.innerHTML += row;
                });
            }
        });
}


window.onload = filterReport;
</script>

</body>
</html>
