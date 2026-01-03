<?php
require_once __DIR__ . '/profile_edit.php';

$editor = new ProfileEdit();
$editor->handle();
$user = $editor->getUser();
$error = $editor->getError();
$success = $editor->getSuccess();
$csrf = $_SESSION['csrf_token'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Your Profile — Happy Tails</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"/>
  <link rel="stylesheet" href="css/style.css?v=4">
</head>
<body class="d-flex flex-column min-vh-100">

  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="assets/logo.png" alt="Logo" height="32" class="me-2">
        HappyTails
      </a>
      <button class="navbar-toggler" type="button"
              data-bs-toggle="collapse" data-bs-target="#mainNavbar"
              aria-controls="mainNavbar" aria-expanded="false"
              aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="contactUs.php">Contact Us</a></li>
          <?php if (isset($_SESSION['username'])): ?>
            <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="registration.php">Register</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container flex-fill py-5">
    <?php if ($success): ?>
      <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card mx-auto shadow" style="max-width: 600px;">
      <div class="card-body" id="viewProfile">
        <h2 class="card-title mb-4">Your Profile</h2>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Password:</strong><?= htmlspecialchars($user['password_enc']) ?></p> 
        <p><strong>First Name:</strong> <?= htmlspecialchars($user['firstName']) ?></p>
        <p><strong>Last Name:</strong> <?= htmlspecialchars($user['lastName']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
        <p><strong>Salary:</strong> $<?= number_format((float) $user['salary'], 2) ?></p>
        <p><strong>SSN:</strong> <?= htmlspecialchars($user['SSN']) ?></p>
        <button id="editBtn" class="btn btn-secondary mt-3">Edit Profile</button>
      </div>
      <div class="card-body" id="editProfile" style="display: none;">
        <h2 class="card-title mb-4">Edit Profile</h2>
        <form method="POST" action="profile.php" novalidate>
          <input type="hidden" name="csrf_token"
                 value="<?= htmlspecialchars($csrf) ?>">
           <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="text"
                   value="<?= htmlspecialchars($user['email']) ?>"
                   class="form-control">
           </div>
           <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password_enc" type="text"
                   value="<?= htmlspecialchars($user['password_enc']) ?>"
                   class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">First Name</label>
            <input name="firstName" type="text"
                   value="<?= htmlspecialchars($user['firstName']) ?>"
                   class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input name="lastName" type="text"
                   value="<?= htmlspecialchars($user['lastName']) ?>"
                   class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <input name="address" type="text"
                   value="<?= htmlspecialchars($user['address']) ?>"
                   class="form-control">
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Phone</label>
              <input name="phone" type="tel"
                     value="<?= htmlspecialchars($user['phone']) ?>"
                     class="form-control">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Salary</label>
              <input name="salary" type="number" step="0.01"
                     value="<?= number_format((float) $user['salary'], 2) ?>"
                     class="form-control">
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label">SSN</label>
            <input name="ssn" type="text" pattern="\d{3}-\d{2}-\d{4}"
                   value="<?= htmlspecialchars($user['SSN']) ?>"
                   class="form-control">
          </div>
          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <button type="button" id="cancelBtn" class="btn btn-link">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer class="bg-light text-center py-3 mt-auto">
    <small>&copy; 2025 Happy Tails</small>
  </footer>
  <script src="profile.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
