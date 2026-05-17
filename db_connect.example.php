<?php
// Copy this file to db_connect.php and set real credentials, or set environment variables.
// Example using environment variables (recommended):
// putenv('DB_HOST=localhost');
// putenv('DB_USER=root');
// putenv('DB_PASS=');
// putenv('DB_NAME=daily_expense_db');

session_start();
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'daily_expense_db';

$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}
?>
