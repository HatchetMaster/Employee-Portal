<?php
require_once __DIR__ . '/RegistrationHandler.php';
$handler = new RegistrationHandler();
list($message, $error) = $handler->handle();
$csrf_token = $handler->getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Portal</title>
      
  <link rel="stylesheet" href="style.css?v=4">
</head>
<body>

  
 <nav class="navbar">
    <div class="brand">
      <img src="assets/logo.png" alt="Logo" height="32">
      <span>Happy Tails</span>
    </div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="contactUs.php">Contact Us</a>
      <?php if (isset($_SESSION['username'])): ?>
        <a href="profile.php">Profile</a>
        <a href="index.php?logout=1">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a class="primary" href="registration.php">Register</a>
      <?php endif; ?>
    </div>
  </nav>

  <header class="hero">
    <h1 style="font-size: 2rem; color: #333; text-align: center; margin-bottom: 0.25rem;">
    Welcome to Happy Tails! 
  </h1>
  <h2 style="font-size: 1.125rem; color: #555; text-align: center; margin-top: 0; margin-bottom: 1.5rem;">
    We are happy you chose to join our crew of clever coders and creative thinkers
  </h2>

  <p style="font-size: 0.95rem; color: #444; line-height: 1.5; margin-bottom: 1rem;">
    At Happy Tails, we craft clever code, spark new ideas, and have fun doing it.  
    Bring your best thoughts—and your quirkiest mug!
  </p>
    
  </header>

  <div class="container">
    <?= $message ?>
    <?= $error ?>
  </div>

  <main class="container">
    <section class="card">
      <h2>Create Your Account</h2>
      <form method="POST" action="registration.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <input type="hidden" name="role" value="employee">

        <div class="form-group">
          <label for="email">Email*</label>
          <input id="email" type="email" name="email" placeholder="you@example.com" required class="form-control">
        </div>

        <div class="form-group">
          <label for="password">Password*</label>
          <input id="password" type="password" name="password" placeholder="••••••••" required class="form-control">
        </div>

        <div class="form-row">
          <div class="form-group half">
            <label for="firstName">First Name*</label>
            <input id="firstName" type="text" name="firstName" placeholder="First" required class="form-control">
          </div>
          <div class="form-group half">
            <label for="lastName">Last Name*</label>
            <input id="lastName" type="text" name="lastName" placeholder="Last" required class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label for="address">Address*</label>
          <input id="address" type="text" name="address" placeholder="123 Main St" required class="form-control">
        </div>

        <div class="form-row">
          <div class="form-group half">
            <label for="phone">Phone</label>
            <input id="phone" type="tel" name="phone" placeholder="(555) 123-4567" class="form-control">
          </div>
          <div class="form-group half">
            <label for="salary">Salary*</label>
            <input id="salary" type="number" name="salary" step="0.01" placeholder="50000.00" required class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label for="ssn">SSN* <small>(123‑45‑6789)</small></label>
          <input id="ssn" type="text" name="ssn" placeholder="123-45-6789"
                 pattern="\d{3}-\d{2}-\d{4}" required class="form-control">
        </div>

        <button type="submit" class="btn-submit">Submit Registration</button>
      </form>
    </section>
  </main>
    
  <script src="school.js"></script>

  
  <footer class="footer">
    <small>&copy; 2025 Happy Tails</small>
  </footer>

  
    
</body>
</html>
