<?php
session_start();

// fixed admin password
$correct_pass = "123";

if (isset($_POST['admin_pass']) && $_POST['admin_pass'] === $correct_pass) {
    $_SESSION['admin_logged_in'] = true;
    header("Location: admin_panel.php");
    exit;
} else {
    echo "<script>alert('Wrong Password!'); window.location='admin_login.php';</script>";
    exit;
}
?>
