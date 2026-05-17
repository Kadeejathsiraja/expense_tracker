<?php
include 'db_connect.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];
$categories = $conn->query("SELECT * FROM categories");

if($_SERVER['REQUEST_METHOD']=='POST'){
    $category_id = $_POST['category'];
    $amount = $_POST['amount'];
    $expense_date = $_POST['expense_date'];
    $description = $_POST['description'];
    $stmt = $conn->prepare("INSERT INTO expenses (user_id,category_id,amount,expense_date,description) VALUES (?,?,?,?,?)");
    $stmt->bind_param("iidss",$user_id,$category_id,$amount,$expense_date,$description);
    if($stmt->execute()){ echo "<script>alert('Expense added!'); window.location='view_expense.php';</script>"; }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Expense</h2>
<form method="POST">
    <label>Category:</label>
    <select name="category" required>
        <?php while($row = $categories->fetch_assoc()){ ?>
            <option value="<?= $row['category_id'] ?>"><?= htmlspecialchars($row['category_name']) ?></option>
        <?php } ?>
    </select>

    <label>Amount:</label>
    <input type="number" name="amount" step="0.01" required>

    <label>Date:</label>
    <input type="date" name="expense_date" required>

    <label>Description:</label>
    <input type="text" name="description">

    <input type="submit" value="Add Expense">
</form>
<p><a href="index.php">Back to Dashboard</a></p>
</div>
</body>
</html>
