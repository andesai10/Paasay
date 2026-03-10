<?php
session_start();
require_once "conn.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "" || $password === "") {
        $error = "Username and Password cannot be empty!";
    } else {

        // Check user in database
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {

            $stmt->bind_result($id, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                // login success
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;

                header("Location: index.html");
                exit;
            } else {
                $error = "Invalid username or password!";
            }

        } else {
            $error = "Invalid username or password!";
        }

        $stmt->close();
    }
}
?>

<?php require_once "header.php"; ?>

<div class="auth-container">
    <div class="login-card">
        <h1 class="form-title">Log In</h1>

        <?php if (isset($error)) { ?>
            <p class="error-msg" style="color:red;"><?= $error ?></p>
        <?php } ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username:</label><br>
                <input type="text" name="username" placeholder="Enter username" required>
            </div>

            <div class="form-group">
                <label>Password:</label><br>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <input type="submit" value="Log In" class="signin-btn">
        </form>

        <div class="form-footer">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>
</div>

<?php require_once "footer.php"; ?>

