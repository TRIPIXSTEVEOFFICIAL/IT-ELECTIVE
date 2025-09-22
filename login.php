<?php
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_input = $_POST['username'] ?? '';
    $password_input = $_POST['password'] ?? '';

    $user_data = $_SESSION['user_data'] ?? null;

    if ($user_data && $username_input === $user_data['username'] && $password_input === $user_data['password']) {
        $_SESSION['authenticated'] = true;
        $_SESSION['username'] = $user_data['username'];
        header("Location: protected_page.php");
        exit();
    } else {
        $error = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<style>
body { padding-top: 50px; background-color: #f8f8f8; }
.navbar { margin-bottom: 30px; }
.form-container { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 5px; }
.error { color: red; margin-bottom: 10px; text-align: center; }
.success { color: green; margin-bottom: 10px; text-align: center; }
input:focus { outline: none !important; box-shadow: none !important; }
</style>
</head>
<body>

<nav class="navbar navbar-default">
  <div class="container-fluid text-center">
    <button class="btn btn-default">Home</button>
    <button class="btn btn-default">Login</button>
    <button class="btn btn-default">Sign Up</button>
  </div>
</nav>

<div class="container">
  <div class="form-container">
    <h2 class="text-center">Login</h2>

    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
      <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" class="form-control" name="username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
  </div>
</div>

</body>
</html>