<?php require_once "header.php"; ?>
<?php
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<style>
.admin-wrapper {
    max-width: 900px;
    margin: 120px auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    color: #075929;
    font-family: "Inter", sans-serif;
}

.admin-title {
    text-align: center;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 5px;
}

.admin-subtitle {
    text-align: center;
    color: #4b5563;
    margin-bottom: 25px;
    font-size: 1rem;
}

.section-title {
    margin-top: 30px;
    margin-bottom: 10px;
    font-size: 1.4rem;
    font-weight: 700;
}

.admin-form {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 35px;
}

.admin-form label {
    font-weight: 700;
}

.admin-form input,
.admin-form textarea {
    padding: 12px 14px;
    border-radius: 10px;
    border: 2px solid #075929;
    font-size: 1rem;
    outline: none;
}

.admin-form input:focus,
.admin-form textarea:focus {
    border-color: #0ea5a4;
}

.admin-btn {
    margin-top: 5px;
    background: #075929;
    color: white;
    border-radius: 10px;
    padding: 12px 26px;
    border: none;
    font-size: 1.1rem;
    cursor: pointer;
    font-weight: 700;
    transition: 0.3s;
}

.admin-btn:hover {
    background: #0b6f3b;
}

.link-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #0ea5a4;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    margin-bottom: 15px;
    font-weight: 700;
    transition: 0.3s;
    align-item: center;
}

.link-btn:hover {
    background: #0c928a;
    transform: translateY(-2px);
}

.delete-btn {
    background: #0b6f3b !important;
}

.logout-btn {
    background: #555 !important;
}

hr {
    border: none;
    height: 2px;
    background: #e5e7eb;
    margin: 30px 0;
}
</style>

<div class="admin-wrapper">
    
    <h1 class="admin-title">Admin Panel</h1>
    <p class="admin-subtitle">Manage places, reviews & messages</p>

    <!-- VIEW BUTTONS -->
    <a href="view_places.php" class="link-btn">View Places</a>
    <a href="admin_messages.php" class="link-btn">View Messages</a>

    <hr>

    <!-- INSERT -->
    <h2 class="section-title">Insert Place</h2>
    <form action="admin_insert.php" method="POST" class="admin-form">

        <label>Category</label>
        <input type="text" name="category" required placeholder="Enter category">

        <label>Place Name</label>
        <input type="text" name="name" required placeholder="Enter place name">

        <label>My Thoughts (Review)</label>
        <textarea name="mythoughts" rows="4" placeholder="Write your review..." required></textarea>

        <button type="submit" class="admin-btn">Insert Place</button>
    </form>

    <hr>

    <!-- UPDATE -->
    <h2 class="section-title">Update Place</h2>
    <form action="admin_update.php" method="POST" class="admin-form">

        <label>Place ID</label>
        <input type="number" name="id" required placeholder="Enter place ID">

        <label>Category</label>
        <input type="text" name="category" required placeholder="Enter new category">

        <label>Place Name</label>
        <input type="text" name="name" required placeholder="Enter new place name">

        <label>My Thoughts (Review)</label>
        <textarea name="mythoughts" rows="4" placeholder="Enter updated thoughts..." required></textarea>

        <button type="submit" class="admin-btn">Update Place</button>
    </form>

    <hr>

    <!-- DELETE -->
    <h2 class="section-title">Delete Place</h2>
    <form method="POST" action="admin_delete.php" class="admin-form">
        <label>Place ID</label>
        <input type="number" name="id" placeholder="Place ID" required>

        <button class="admin-btn delete-btn">Delete</button>
    </form>

    <a href="index.html" class="link-btn logout-btn">Logout</a>
</div>

<?php require_once "footer.php"; ?>
