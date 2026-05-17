<?php
include 'db_connect.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];

$id = $_GET['id'];
$income = $conn->query("SELECT * FROM incomes WHERE income_id=$id AND user_id=$user_id")->fetch_assoc();

if($_SERVER['REQUEST_METHOD']=='POST'){
    $amount = $_POST['amount'];
    $income_date = $_POST['income_date'];
    $source = $_POST['source'];

    $stmt = $conn->prepare("UPDATE incomes SET amount=?, income_date=?, source=? WHERE income_id=? AND user_id=?");
    $stmt->bind_param("dssii",$amount,$income_date,$source,$id,$user_id);
    if($stmt->execute()){ echo "<script>alert('Income updated!'); window.location='view_income.php';</script>"; }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Income</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Edit Income</h2>
<form method="POST">
    <label>Amount:</label>
    <input type="number" name="amount" step="0.01" value="<?= $income['amount'] ?>" required>

    <label>Date:</label>
    <input type="date" name="income_date" value="<?= $income['income_date'] ?>" required>

    <label>Source:</label>
    <input type="text" name="source" value="<?= htmlspecialchars($income['source']) ?>">

    <input type="submit" value="Update Income">
</form>
<p><a href="view_income.php">Back to Incomes</a></p>
</div>
</body>
</html>
