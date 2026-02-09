<?php
session_start();

// If the user is already logged in, send them to their dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'student') {
        header("Location: stud_dashboard.php");
    } else {
        header("Location: admin_dashboard.php");
    }
    exit();
}

// If not logged in, go to the login page
header("Location: login.php");
exit();
?>