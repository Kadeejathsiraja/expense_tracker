<?php
include 'db_connect.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];

$res = $conn->query("
    SELECT e.*, c.category_name FROM expenses e
    JOIN categories c ON e.category_id=c.category_id
    WHERE e.user_id=$user_id
    ORDER BY e.expense_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Expenses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Your Expenses</h2>
<table>
<tr>
<th>ID</th><th>Category</th><th>Amount</th><th>Date</th><th>Description</th><th>Actions</th>
</tr>
<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?= $row['expense_id'] ?></td>
<td><?= htmlspecialchars($row['category_name']) ?></td>
<td><?= $row['amount'] ?></td>
<td><?= $row['expense_date'] ?></td>
<td><?= htmlspecialchars($row['description']) ?></td>
<td>
<a href="edit_expense.php?id=<?= $row['expense_id'] ?>">Edit</a>
<a href="delete_expense.php?id=<?= $row['expense_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<p><a href="index.php">Back to Dashboard</a></p>
</div>
</body>
</html>
