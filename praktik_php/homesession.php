<!DOCTYPE html>
<html>
<head>
    <title>Home Session</title>
</head>
<body>
    <?php
    session_start();
    if (isset($_SESSION['status']) && $_SESSION['status'] == 'login') {
        echo "selamat datang " . $_SESSION['username'];
        echo '<br><a href="sessionLogout.php">Log Out</a>';
    } else {
        echo "anda belum login. silahkan ";
        echo '<a href="sessionLoginForm.html">Log In</a>';
    }
    ?>
</body>
</html>