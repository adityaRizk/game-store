<?php
require "../auth/auth.php";
require "Customer.php";
$auth = new Auth;
$customer = new Customer;

if($auth->cekLogin()){
    $auth->cekRole('admin');
}else{
    header("Location: ../auth/login.php");
}

if(isset($_POST['submit'])){
    $customer->edit($_GET['id']);
    header('location: index.php');
}

$user = $customer->show($_GET['id']);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Customer</title>
    <link rel="stylesheet" href="customer.css">
</head>
<body>
    <div class="container">
        <?php require '../nav.php'; ?>
            <div class="edit">
                <h1>Edit Customer</h1>
                <form action="" method="post">
                    <label class="label" for="username">username</label>
                    <input required class="input" type="text" value="<?= $user['username'] ?>" name="username" id="username">

                    <label class="label" for="password">password</label>
                    <input required class="input" type="password" name="password" id="password">
                    
                    <label class="label" for="email">email</label>
                    <input required class="input" type="email" value="<?= $user['email'] ?>" name="email" id="email">
                    
                    <label class="label" for="role">role</label>
                    <select class="drop" name="role" id="role">
                        <option value="customer" <?= $user['role'] == "customer" ? "selected" : "" ?>>Customer</option>
                        <option value="admin" <?= $user['role'] == "admin" ? "selected" : "" ?>>Admin</option>
                    </select>
                    
                    <button class="button" type="submit" name="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>