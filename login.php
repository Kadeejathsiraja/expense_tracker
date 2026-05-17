<?php
include 'db_connect.php';

// start session only if none active to avoid the notice
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows==1){
        $user = $res->fetch_assoc();
        if(password_verify($password,$user['password'])){
            $_SESSION['user_id']=$user['user_id'];
            $_SESSION['username']=$user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error="Invalid password";
        }
    } else {
        $error="User not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Expense Tracker - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <!-- Project title added -->
    <h1>Expense Tracker</h1>

    <h2>Login</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" value="Login">
    </form>
    <p><a href="register.php">Don't have an account? Register</a></p>
</div>
</body>
</html>