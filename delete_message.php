<?php
require_once "conn.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM contact_submissions WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Message deleted successfully!'); window.location='admin_messages.php';</script>";
    } else {
        echo "<script>alert('Error deleting message.'); window.location='admin_messages.php';</script>";
    }

    $stmt->close();
} else {
    header("Location: admin_messages.php");
    exit;
}
?>
