<?php
include 'db_connect.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Totals
$total_income = $conn->query("SELECT SUM(amount) as total FROM incomes WHERE user_id=$user_id")->fetch_assoc()['total'];
$total_expense = $conn->query("SELECT SUM(amount) as total FROM expenses WHERE user_id=$user_id")->fetch_assoc()['total'];
$balance = $total_income - $total_expense;

// Monthly summary
$summary = $conn->query("
    SELECT month,
        SUM(total_income) AS total_income,
        SUM(total_expense) AS total_expense
    FROM (
        SELECT DATE_FORMAT(income_date, '%Y-%m') AS month, SUM(amount) AS total_income, 0 AS total_expense
        FROM incomes WHERE user_id=$user_id GROUP BY month
        UNION
        SELECT DATE_FORMAT(expense_date, '%Y-%m') AS month, 0 AS total_income, SUM(amount) AS total_expense
        FROM expenses WHERE user_id=$user_id GROUP BY month
    ) AS monthly_totals
    GROUP BY month
    ORDER BY month DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>

<div class="summary">
    <div class="box">Total Income<br>₹<?= $total_income ?: 0 ?></div>
    <div class="box">Total Expense<br>₹<?= $total_expense ?: 0 ?></div>
    <div class="box">Balance<br>₹<?= $balance ?: 0 ?></div>
</div>

<ul>
    <li><a href="add_expense.php">Add Expense</a></li>
    <li><a href="view_expense.php">View Expenses</a></li>
    <li><a href="add_income.php">Add Income</a></li>
    <li><a href="view_income.php">View Incomes</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

<h3>Monthly Summary</h3>
<table>
    <tr>
        <th>Month</th>
        <th>Total Income (₹)</th>
        <th>Total Expense (₹)</th>
        <th>Balance (₹)</th>
    </tr>
    <?php while($row = $summary->fetch_assoc()){
        $month = $row['month'];
        $income = $row['total_income'] ?: 0;
        $expense = $row['total_expense'] ?: 0;
        $balance_month = $income - $expense;
        echo "<tr>
                <td>$month</td>
                <td>$income</td>
                <td>$expense</td>
                <td>$balance_month</td>
              </tr>";
    } ?>
</table>
</div>
</body>
</html>
