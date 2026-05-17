<?php
include 'db_connect.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];

$res = $conn->query("SELECT * FROM incomes WHERE user_id=$user_id ORDER BY income_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Incomes</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Your Incomes</h2>
<table>
<tr>
<th>ID</th><th>Amount</th><th>Date</th><th>Source</th><th>Actions</th>
</tr>
<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?= $row['income_id'] ?></td>
<td><?= $row['amount'] ?></td>
<td><?= $row['income_date'] ?></td>
<td><?= htmlspecialchars($row['source']) ?></td>
<td>
<a href="edit_income.php?id=<?= $row['income_id'] ?>">Edit</a>
<a href="delete_income.php?id=<?= $row['income_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<p><a href="index.php">Back to Dashboard</a></p>
</div>
</body>
</html>
