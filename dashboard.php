<?php
session_start();
require "databaseconnection.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(403); 
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$income_sql = "SELECT SUM(amount) AS total_income FROM income WHERE user_id = ?";
$stmt = $conn->prepare($income_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$total_income = $result->fetch_assoc()['total_income'] ?? 0;

$expense_sql = "SELECT SUM(amount) AS total_expense FROM expense WHERE user_id = ?";
$stmt = $conn->prepare($expense_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$total_expense = $result->fetch_assoc()['total_expense'] ?? 0;

$balance = $total_income - $total_expense;

$month_sql = "SELECT SUM(amount) AS month_total FROM (
                SELECT amount, date FROM income WHERE user_id = ? 
                UNION ALL 
                SELECT -amount, date FROM expense WHERE user_id = ? 
              ) AS monthly
              WHERE MONTH(date) = MONTH(CURRENT_DATE()) AND YEAR(date) = YEAR(CURRENT_DATE())";
$stmt = $conn->prepare($month_sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$month_total = $result->fetch_assoc()['month_total'] ?? 0;

$transaction_sql = "SELECT 'Income' AS type, amount, source AS description, date 
                    FROM income WHERE user_id = ? 
                    UNION ALL 
                    SELECT 'Expense', amount, category, date 
                    FROM expense WHERE user_id = ? 
                    ORDER BY date DESC LIMIT 5";
$stmt = $conn->prepare($transaction_sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

echo json_encode([
    "total_income" => $total_income,
    "total_expense" => $total_expense,
    "balance" => $balance,
    "month_total" => $month_total,
    "transactions" => $transactions
]);
?>
