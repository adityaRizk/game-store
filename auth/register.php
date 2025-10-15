<?php
require "auth.php";

$auth = new Auth;

if(isset($_POST['submit'])){
    $auth->register();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="container">
        <div class="register">
            <h1>Register Form</h1>
            <form action="" method="post">
                <label for="username">username</label>
                <input type="text" name="username" required><br>
                
                <label for="password">password</label>
                <input type="text" name="password" required><br>
                
                <label for="email">email</label>
                <input type="text" name="email" required><br>
        
                <button type="submit" name="submit">submit</button>
            </form>
            <a href="login.php">Sudah punya akun? <i>silahkan login</i></a>
        </div>
    </div>
</body>
</html>