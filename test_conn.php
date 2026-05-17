<?php
$conn = new mysqli("localhost", "root", "", "daily_expense_db");
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);
echo "DB Connected Successfully!";
?>
