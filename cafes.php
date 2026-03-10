<?php require_once "header.php"; ?>
<?php require_once "conn.php"; ?>

<style>
.list-wrapper {
    max-width: 1100px;
    margin: 140px auto 60px auto;
    padding: 20px;
}

.list-title {
    font-size: 2.6rem;
    font-weight: 800;
    color: #075929;
    text-align: center;
    margin-bottom: 30px;
}

.place-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    margin-bottom: 20px;
    transition: 0.3s;
}

.place-card:hover {
    transform: translateY(-4px);
}

.place-name {
    font-size: 1.6rem;
    font-weight: 800;
    color: #075929;
    margin-bottom: 8px;
}

.my-thoughts-title {
    font-size: 1rem;
    color: #0ea5a4;
    font-weight: 700;
    margin-bottom: 6px;
}

.my-thoughts-text {
    font-size: 1rem;
    color: #444;
    line-height: 1.5;
    white-space: pre-wrap;
}

.no-places {
    text-align: center;
    font-size: 1.2rem;
    padding: 40px;
    color: #555;
}
</style>

<div class="list-wrapper">
    <h1 class="list-title">Cafes in Goa</h1>

    <?php
    // Load cafes category from DB
    $stmt = $conn->prepare("SELECT name, mythoughts FROM places WHERE category = 'cafes' ORDER BY id DESC");
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($name, $mythoughts);

    if ($stmt->num_rows > 0) {
        while ($stmt->fetch()) {
            echo "
            <div class='place-card'>
                <div class='place-name'>".htmlspecialchars($name)."</div>

                <div class='my-thoughts-title'>My Thoughts:</div>
                <div class='my-thoughts-text'>".nl2br(htmlspecialchars($mythoughts))."</div>
            </div>
            ";
        }
    } else {
        echo "<div class='no-places'>No cafes added yet.</div>";
    }

    $stmt->close();
    $conn->close();
    ?>
</div>

<?php require_once "footer.php"; ?>
