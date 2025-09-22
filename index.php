<?php
session_start();

$password_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lastname = $_POST['lastname'] ?? '';
    $firstname = $_POST['firstname'] ?? '';
    $username = $_POST['username'] ?? '';
    $gmail = $_POST['gmail'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{6,12}$/', $password)) {
        $password_error = 'Password complexity requirements not met! Password must contain at least:
        <ul style="text-align:left; margin:5px 0 0 20px; padding:0;">
            <li>1 uppercase letter</li>
            <li>1 lowercase letter</li>
            <li>Numbers</li>
            <li>No special characters</li>
            <li>Minimum 6 characters</li>
            <li>Maximum 12 characters</li>
        </ul>';
    } else {
        $_SESSION['user_data'] = [
            'lastname' => $lastname,
            'firstname' => $firstname,
            'username' => $username,
            'gmail' => $gmail,
            'password' => $password
        ];
        $_SESSION['success'] = 'Sign up successful!';
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign Up</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<style>
body { padding-top: 50px; background-color: #f8f8f8; }
.navbar { margin-bottom: 30px; }
.form-container { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 5px; }
input:focus { outline: none !important; box-shadow: none !important; }
.alert ul { margin: 0; padding-left: 20px; }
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
    <h2 class="text-center">Sign Up</h2>

    <?php if ($password_error): ?>
        <div class="alert alert-danger" role="alert" style="text-align:center;">
            <?= $password_error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Last Name</label>
        <input type="text" class="form-control" name="lastname" required>
      </div>
      <div class="form-group">
        <label>First Name</label>
        <input type="text" class="form-control" name="firstname" required>
      </div>
      <div class="form-group">
        <label>Username</label>
        <input type="text" class="form-control" name="username" required>
      </div>
      <div class="form-group">
        <label>Gmail</label>
        <input type="email" class="form-control" name="gmail" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" name="password" required minlength="6" maxlength="12">
      </div>
      <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
    </form>
  </div>
</div>

</body>
</html>