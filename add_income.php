<?php
include 'db_connect.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD']=='POST'){
    $amount = $_POST['amount'];
    $income_date = $_POST['income_date'];
    $source = $_POST['source'];

    $stmt = $conn->prepare("INSERT INTO incomes (user_id,amount,income_date,source) VALUES (?,?,?,?)");
    $stmt->bind_param("idss",$user_id,$amount,$income_date,$source);
    if($stmt->execute()){
        echo "<script>alert('Income added!'); window.location='view_income.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Income</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Income</h2>
<form method="POST">
    <label>Amount:</label>
    <input type="number" name="amount" step="0.01" required>

    <label>Date:</label>
    <input type="date" name="income_date" required>

    <label>Source:</label>
    <input type="text" name="source">

    <input type="submit" value="Add Income">
</form>
<p><a href="index.php">Back to Dashboard</a></p>
</div>
</body>
</html>
