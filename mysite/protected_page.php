<!DOCTYPE html>
<html>
    <head>
        <title>
            protected page
</title>
</head>
<body>
    <?php
    session_start();
    if(!$_SESSION['authenticated']){
        header('location: logout.php');
    }
    ?>
    <div>
        <h3>This is protected page</h3>
</div>
</body>
</html>