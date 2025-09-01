<?php


// Check if user is not logged in, redirect to login page
if (!isset($_SESSION['loggedin']) && basename($_SERVER['PHP_SELF']) != 'user_login.php') {
    header("Location: user_login.php");
    exit();
}
?>