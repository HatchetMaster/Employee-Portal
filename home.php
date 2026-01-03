<?php
error_reporting(E_ALL ^ E_NOTICE);
ini_set('session.use_only_cookies', '1');
session_start();
if (isset($_SESSION['username'])) {
    echo "Welcome " . htmlspecialchars($_SESSION['username']) . ";";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Portal</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <link rel="stylesheet" href="css/style.css?v=3">

  <script
    src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJ+..."
    crossorigin="anonymous"
  ></script>

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
  ></script>
</head>
<body class="d-flex flex-column min-vh-100">

  
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="assets/logo.png" alt="Logo" height="32" class="me-2">
        Happy Tails
      </a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#mainNavbar"
        aria-controls="mainNavbar"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          
          <li class="nav-item">
            <a class="nav-link" href="home.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contactUs.php">Contact Us</a>
          </li>

          <?php if (isset($_SESSION['username'])): ?>
            <li class="nav-item">
              <a class="nav-link" href="profile.php">
                Profile
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php?logout=1">
                Logout
              </a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="login.php">
                Login
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="registration.php">
                Register
              </a>
            </li>
          <?php endif; ?>

        </ul>
      </div>
    </div>
  </nav>

  
  <main class="container text-center flex-fill py-5">
    <h1 class="display-4 mb-4">Welcome to the Happy Tails Employee Portal!</h1>
    <p class="lead mb-5">
      New employees can register below. Current employees, please log in.
    </p>
    <div class="d-flex justify-content-center gap-3">
    <a href="registration.php"
       class="btn btn-primary btn-lg btn">
      <i class="bi bi-person-plus-fill me-2"></i>
      Register
    </a>
    <a href="login.php"
       class="btn btn-outline-secondary btn-lg btn">
      <i class="bi bi-box-arrow-in-right me-2"></i>
        Login
      </a>
    </div>
  </main>
  
  <footer class="bg-light text-center py-3 mt-auto">
    <small>&copy; 2025 Happy Tails</small>
  </footer>
  
</body>
</html>