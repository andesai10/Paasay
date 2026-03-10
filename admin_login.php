<?php require_once "header.php"; ?>

<style>
.admin-login-container {
    margin: 120px auto;
    max-width: 400px;
    background: #ffffff;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.20);
    text-align: center;
    color: #075929;
    font-family: 'Inter', sans-serif;
}

.admin-login-title {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 10px;
}

.admin-login-sub {
    font-size: 1rem;
    color: #4b5563;
    margin-bottom: 25px;
}

.admin-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
    text-align: left;
}

.admin-form label {
    font-weight: 700;
}

.admin-form input {
    padding: 12px 14px;
    border-radius: 10px;
    border: 2px solid #075929;
    font-size: 1rem;
}

.admin-form input:focus {
    border-color: #0ea5a4;
}

.admin-btn {
    margin-top: 10px;
    background: #075929;
    color: white;
    border-radius: 10px;
    padding: 12px 26px;
    border: none;
    font-size: 1.1rem;
    cursor: pointer;
    font-weight: 700;
}

.admin-btn:hover {
    background: #0b6f3b;
}

.back-home {
    display: block;
    margin-top: 15px;
    text-decoration: none;
    color: #0ea5a4;
    font-weight: 700;
}
.back-home:hover {
    text-decoration: underline;
}
</style>

<div class="admin-login-container">
    <h1 class="admin-login-title">Admin Login</h1>
    <p class="admin-login-sub">Enter the admin password to continue</p>

    <form action="admin_check.php" method="POST" class="admin-form">

        <label>Admin Password</label>
        <input type="password" name="admin_pass" placeholder="Enter admin password" required>

        <button type="submit" class="admin-btn">Log In</button>
    </form>

    <a href="index.html" class="back-home">← Back to Home</a>
</div>

<?php require_once "footer.php"; ?>
