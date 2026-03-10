<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Paasay – Goa Travel Guide</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="nav-container">
      <a class="logo" href="index.html">
          <img src="logo.png" class="logo-img" alt="Paasay Logo">
          <h1 class="logo-text">Paasay</h1>
      </a>

      <nav>
        <ul class="nav-list">

          <li><a href="index.html">Home</a></li>
          <li><a href="contact.php">Contact</a></li>

          <li class="dropdown">
            <a class="drop-btn">Go To ▾</a>
            <ul class="dropdown-menu">
              <li><a href="cafes.php">Cafes</a></li>
              <li><a href="beaches.php">Beaches</a></li>
              <li><a href="temples.php">Temples</a></li>
              <li><a href="churches.php">Churches</a></li>
              <li><a href="hidden_spots.php">Hidden Spots</a></li>
              <li><a href="parks.php">Parks</a></li>
            </ul>
          </li>

          <?php if (isset($_SESSION['username'])): ?>
              <li><a href="#">Hi, <?= htmlspecialchars($_SESSION['username']) ?></a></li>
              <li><a href="logout.php" style="color:#ffcccc;">Logout</a></li>
          <?php else: ?>
              <li><a href="login.php">Log In</a></li>
              <li><a href="signup.php">Sign Up</a></li>
          <?php endif; ?>

        </ul>
      </nav>
  </div>
</header>
