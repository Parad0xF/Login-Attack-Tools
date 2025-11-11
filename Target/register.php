<?php
$mysqli = new mysqli("localhost", "test", "password", "hacker_db");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    $hash = password_hash($pass, PASSWORD_BCRYPT);

    $stmt = $mysqli->prepare("INSERT INTO hacker_table (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $user, $hash);
    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Username already exists or invalid input.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container mt-5">
  <h3 class="text-center">Register</h3>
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
        <button type="submit" class="btn btn-success btn-block">Register</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
