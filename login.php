<?php
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/LoginHandler.php';

$handler = new LoginHandler();
list($redirect, $successMsg, $errorMsg) = $handler->handle();
if ($redirect !== null) {
    header('Location: ' . $redirect);
    exit;
}
$csrf = $handler->getCsrfToken();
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
  <main class="container flex-fill d-flex flex-column justify-content-center py-5">
    <?= $successMsg ?>
    <?= $errorMsg ?>

    <div class="card mx-auto p-4 shadow 
                w-75 w-sm-75 w-md-50
                h-50 h-sm-75 h-md-100">
      <h2 class="text-center mb-4">Login</h2>
      <form method="POST" action="login.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input
            id="email"
            type="email"
            name="email"
            class="form-control"
            placeholder="you@example.com"
            required
          >
        </div>

        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <input
            id="password"
            type="password"
            name="password"
            class="form-control"
            placeholder="••••••••"
            required
          >
        </div>

        <button type="submit" class="btn btn-primary w-100">
          Login
        </button>
      </form>
    </div>
  </main>
  <footer class="bg-light text-center py-3 mt-auto">
    <small>&copy; 2025 Happy Tails</small>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>