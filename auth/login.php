<?php
require "auth.php";

$auth = new Auth;
$error='';
if(isset($_POST['submit'])){
    $error = $auth->login();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <div class="login">
            <h1>Login Form</h1>
            <form action="" method="post">
                <label for="username">username</label>
                <input type="text" name="username" required><br><br>
                
                <label for="password">password</label>
                <input type="password" name="password" required>
    
                <p class="error"><?= $error ?></p>
    
                <button type="submit" name="submit">submit</button>
            </form>
            <a href="register.php">Belum punya akun? <i> Daftar disini</i>  </a>
        </div>
    </div>
</body>
</html>