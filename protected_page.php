<?php
session_start();

if (!($_SESSION['authenticated'] ?? false)) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? 'User';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Protected Page</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<style>
body { padding-top: 50px; background-color: #f8f8f8; }
.navbar { margin-bottom: 30px; }
.container-box { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 5px; text-align: center; }
button { margin: 2px; }
</style>
</head>
<body>

<nav class="navbar navbar-default">
  <div class="container-fluid text-center">
    <button class="btn btn-default">Home</button>
    <button class="btn btn-default">Login</button>
    <button class="btn btn-default">Sign Up</button>
    <button class="btn btn-default">Logout</button>
  </div>
</nav>

<div class="container">
  <div class="container-box">
    <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
    <p>This is a protected page. Only logged-in users can see this.</p>
  </div>
</div>

</body>
</html>