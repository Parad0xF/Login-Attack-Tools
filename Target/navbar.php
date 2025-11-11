<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="index.php">
    <i class="fas fa-code"></i> My Website
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="index.php">Welcome</a></li>
      <?php if (!isset($_SESSION['user'])): ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user']); ?>)</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
