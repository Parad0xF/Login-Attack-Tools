<?php
session_start();
$mysqli = new mysqli("localhost", "test", "password", "hacker_db");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim($_POST['username']);
  $pass = trim($_POST['password']);

  $stmt = $mysqli->prepare("SELECT password FROM hacker_table WHERE username=?");
  $stmt->bind_param("s", $user);
  $stmt->execute();
  $stmt->bind_result($hash);
  $stmt->fetch();
  $stmt->close();

  if ($hash && password_verify($pass, $hash)) {
    $_SESSION['user'] = $user;
    header("Location: home.php");
    exit();
  } else {
    $error = "Invalid username or password.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container mt-5">
  <h3 class="text-center">Login</h3>
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
  <?php endif; ?>

  <div class="row">
    <div class="col-md-6 offset-md-3">
      <form method="POST">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
