<?php
require_once "conn.php";

if (!empty($_POST['username'])) {
    $username = $_POST['username'];

    $query = "SELECT username FROM users WHERE username='$username'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo "<span style='color:red'>This username already exists</span>";
    } else {
        echo "<span style='color:green'>Username available</span>";
    }
}
?>
