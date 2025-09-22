<?php
    $email = $_POST['email'];
    $password = $_POST['password'];
    if($email == 'xzy@gmail.com' && $password == 'password123'){
        session_start();
        $_SESSION['authenticated'] = true;
        header('location: protected_page.php');
    }
    else{
        session_start();
        $_SESSION['login_error_msg']='Invalid email or password';
        header('location: login.php');
    }
?>