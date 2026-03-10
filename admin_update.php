<?php
require_once "conn.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? '';
    $category = $_POST['category'] ?? '';
    $name = $_POST['name'] ?? '';
    $mythoughts = $_POST['mythoughts'] ?? '';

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

    if ($id && $category && $name && $mythoughts) {

        $stmt = $conn->prepare(
            "UPDATE places SET category=?, name=?, mythoughts=? WHERE id=?"
        );

        if ($stmt) {
            $stmt->bind_param("sssi", $category, $name, $mythoughts, $id);

            if ($stmt->execute()) {
                echo "<h2 style='color:green;'>✔ Place updated successfully!</h2>";
            } else {
                echo "<h2 style='color:red;'>✘ Update failed: " . htmlspecialchars($stmt->error) . "</h2>";
            }

            $stmt->close();
        } else {
            echo "<h2 style='color:red;'>✘ Prepare failed: " . htmlspecialchars($conn->error) . "</h2>";
        }

    } else {
        echo "<h2 style='color:red;'>✘ All fields are required!</h2>";
    }

    echo "
        <br>
        <a href='admin_panel.php' style='
            display:inline-block;
            margin-top:15px;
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
