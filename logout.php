<?php


include 'db_connect.php'; // session already started

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
