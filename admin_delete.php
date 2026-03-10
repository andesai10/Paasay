<?php
require_once "conn.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? '';

    echo "<div style='
        margin:50px auto;
        padding:25px;
        max-width:500px;
        background:#ffffff;
        border-radius:12px;
        box-shadow:0 5px 20px rgba(0,0,0,0.15);
        font-family:Arial;
        text-align:center;
        color:#075929;
    '>";

    if ($id) {

        $stmt = $conn->prepare("DELETE FROM places WHERE id=?");

        if ($stmt) {
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                echo "<h2 style='color:green;'>Place deleted successfully!</h2>";
            } else {
                echo "<h2 style='color:red;'>Delete failed: " . htmlspecialchars($stmt->error) . "</h2>";
            }

            $stmt->close();
        } else {
            echo "<h2 style='color:red;'>Prepare failed: " . htmlspecialchars($conn->error) . "</h2>";
        }

    } else {
        echo "<h2 style='color:red;'>ID is required!</h2>";
    }

    // Back button
    echo "
        <br>
        <a href='admin_panel.php' style='
            display:inline-block;
            margin-top:15px;
            margin-bottom:100px;
            padding:10px 20px;
            background:#075929;
            color:white;
            text-decoration:none;
            border-radius:8px;
            font-size:16px;
            font-weight:bold;
        '>← Back to Admin Panel</a>
    ";

    echo "</div>";

} else {
    echo "<h2 style='color:red;'>Invalid Request</h2>";
}

$conn->close();
?>
