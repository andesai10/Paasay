<?php require_once "header.php"; ?>
<?php require_once "conn.php"; ?>

<style>
.table-container {
    max-width: 1000px;
    margin: 50px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    font-family: Arial;
    color: #075929;
}

.table-container h1 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 15px;
    font-weight: 800;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th,
.data-table td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
    vertical-align: top;
}

.data-table th {
    background: #075929;
    color: #fff;
    text-align: left;
}

.data-table tr:hover {
    background: #f5f5f5;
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

<div class="table-container">
    <h1>Places Database</h1>

    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Place Name</th>
            <th>My Thoughts</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM places ORDER BY id DESC");

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                echo "
                <tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['category']) . "</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . nl2br(htmlspecialchars($row['mythoughts'])) . "</td>
                </tr>";
            }
        } else {
            echo "
            <tr>
                <td colspan='4' style='text-align:center; padding:20px; font-size:1.2rem;'>
                    No places found.
                </td>
            </tr>";
        }
        ?>
    </table>

    <a href='admin_panel.php' class="back-btn">← Back to Admin Panel</a>
</div>

<?php require_once "footer.php"; ?>
