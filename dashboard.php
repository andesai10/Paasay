<?php
session_start();
require_once "config.php";
require_once "header.php";

// Block access if not logged in OR if admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== "user") {
    header("Location: login.php");
    exit;
}
?>
<div class="container">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>
    
    <p>You are logged in as a normal user.</p>

    <a href="index.html" class="btn">Go to Home</a>
</div>

<?php require_once "footer.php"; ?>
