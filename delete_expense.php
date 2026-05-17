<?php
include 'db_connect.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];
$id = $_GET['id'];
$conn->query("DELETE FROM expenses WHERE expense_id=$id AND user_id=$user_id");
header("Location: view_expense.php");
exit;
