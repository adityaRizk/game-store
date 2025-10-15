<?php
require "../auth/auth.php";
require "Customer.php";
$auth = new Auth;

if($auth->cekLogin()){
    $auth->cekRole('admin');
}else{
    header("Location: ../auth/login.php");
}
    
$i = 1;
$customer = new Customer;
$users = $customer->read();

if(isset($_POST['submit'])){
    $customer->create();
    header('location: index.php');
}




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
        
        <div class="content">
            <div class="user">
                <table >
                    <tr >
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>

                        <?php foreach($users as $user){ ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $user['username']; ?></td>
                                <td><?= $user['email']; ?></td>
                                <td><?= $user['role']; ?></td>
                                <td class="aksi" width='200px'>
                                        <a href="editCustomer.php?id=<?= $user['id'] ?>"  class="button-edit">edit</a>
                                        <a href="deleteCustomer.php?id=<?= $user['id'] ?>" class="button-delete" onclick="confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php }?>
                </table>
            </div>
            <div class="create">
                <form action="" method="post">
                    <label class="label" for="username">username</label>
                    <input required class="input" type="text" name="username" id="username">

                    <label class="label" for="password">password</label>
                    <input required class="input" type="password" name="password" id="password">
                    
                    <label class="label" for="email">email</label>
                    <input required class="input" type="email" name="email" id="email">
                    
                    <label class="label" for="role">role</label>
                    <select class="drop" name="role" id="role">
                        <option value="customer">Customer</option>
                        <option value="admin">Admin</option>
                    </select>
                    
                    <button class="button" type="submit" name="submit">Submit</button>
                </form>
            </div>
        </div>
        <!-- <div class="edit" id="edit">
            <div class="popup-head">
                <h1>Edit User</h1>
                <p onclick="hide()">X</p>
            </div>
            <form action="" method="post">
                <label class="label-create" for="username-edit">username</label>
                <input required class="input-create" type="text" name="username-edit" id="username-edit">

                <label class="label-create" for="password-edit">password</label>
                <input required class="input-create" type="password" name="password-edit" id="password-edit">
                
                <label class="label-create" for="email-edit">email</label>
                <input required class="input-create" type="email" name="email-edit" id="email-edit">
                
                <label class="label-create" for="role">role</label>
                <select class="drop-create" name="role" id="role-edit">
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
                
                <button class="button-create" type="submit" name="button-create">Submit</button>
            </form>
        </div> -->
    </div>

    <!-- <script>
        edit = document.getElementById("edit")
        username = document.getElementById("username-edit")
        password = document.getElementById("password-edit")
        email = document.getElementById("email-edit")
        drop = document.getElementById("drop-edit")

        function show($id){
            edit.style.display = "block"
        }
        
        function hide($id){
            edit.style.display = "none"
        }



        
    </script> -->
</body>
</html>