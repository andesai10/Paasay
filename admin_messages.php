<?php require_once "header.php"; ?>
<?php require_once "conn.php"; ?>

<style>
/* Beautiful table styling */
.message-container {
    max-width: 900px;
    margin: 60px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    color: #075929;
}

.message-container h1 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 2rem;
    font-weight: 800;
}

.message-table {
    width: 100%;
    border-collapse: collapse;
}

.message-table th, .message-table td {
    padding: 15px;
    border-bottom: 1px solid #e0e0e0;
    text-align: left;
}

.message-table th {
    background: #075929;
    color: white;
    font-size: 1.1rem;
}

.message-table tr:hover {
    background: #f4f4f4;
}

.delete-btn {
    background: #b20000;
    color: white;
    padding: 7px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.delete-btn:hover {
    background: #800000;
}
.back-btn {
    display: block;
    width: fit-content;
    margin: 25px auto 0 auto;
    padding: 12px 22px;
    background: #075929;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    font-size: 1.1rem;
    transition: 0.3s;
}

.back-btn:hover {
    background: #0b6f3b;
    transform: translateY(-2px);
}
</style>

<div class="message-container">
    <h1>Contact Messages</h1>

    <table class="message-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Action</th>
        </tr>
<a href='admin_panel.php' class="back-btn">← Back to Admin Panel</a>
        <?php
        $result = $conn->query("SELECT * FROM contact_submissions ORDER BY id DESC");

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['email']) . "</td>
                    <td>" . nl2br(htmlspecialchars($row['message'])) . "</td>
                    <td><a class='delete-btn' href='delete_message.php?id={$row['id']}'>Delete</a></td>
                </tr>";
            }
        } else {
            echo "
            <tr>
                <td colspan='5' style='text-align:center; padding:20px; font-size:1.2rem;'>No messages yet.</td>
            </tr>";
        }
        ?>
    </table>
</div>

<?php require_once "footer.php"; ?>
