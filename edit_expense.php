<?php
include 'db_connect.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];

$id = $_GET['id'];
$expense = $conn->query("SELECT * FROM expenses WHERE expense_id=$id AND user_id=$user_id")->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");

if($_SERVER['REQUEST_METHOD']=='POST'){
    $category_id = $_POST['category'];
    $amount = $_POST['amount'];
    $expense_date = $_POST['expense_date'];
    $description = $_POST['description'];
    $stmt = $conn->prepare("UPDATE expenses SET category_id=?, amount=?, expense_date=?, description=? WHERE expense_id=? AND user_id=?");
    $stmt->bind_param("idssii",$category_id,$amount,$expense_date,$description,$id,$user_id);
    if($stmt->execute()){ echo "<script>alert('Updated!'); window.location='view_expense.php';</script>"; }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Edit Expense</h2>
<form method="POST">
    <label>Category:</label>
    <select name="category" required>
        <?php while($row = $categories->fetch_assoc()){ 
            $sel = $row['category_id']==$expense['category_id'] ? 'selected' : ''; ?>
            <option value="<?= $row['category_id'] ?>" <?= $sel ?>><?= htmlspecialchars($row['category_name']) ?></option>
        <?php } ?>
    </select>

    <label>Amount:</label>
    <input type="number" name="amount" step="0.01" value="<?= $expense['amount'] ?>" required>

    <label>Date:</label>
    <input type="date" name="expense_date" value="<?= $expense['expense_date'] ?>" required>

    <label>Description:</label>
    <input type="text" name="description" value="<?= htmlspecialchars($expense['description']) ?>">

    <input type="submit" value="Update Expense">
</form>
<p><a href="view_expense.php">Back to Expenses</a></p>
</div>
</body>
</html>
