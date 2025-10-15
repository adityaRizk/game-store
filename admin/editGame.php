<?php
require "../auth/auth.php";
require "Game.php";
$auth = new Auth;
$game = new Game;

if($auth->cekLogin()){
    $auth->cekRole('admin');
}else{
    header("Location: ../auth/login.php");
}

if(isset($_POST['submit'])){
    $game->edit($_GET['id']);
    header('location: games.php');
}

$user = $game->show($_GET['id']);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Game</title>
    <link rel="stylesheet" href="customer.css">
</head>
<body>
    <div class="container">
        <?php require '../nav.php'; ?>
            <div class="edit">
                <h1>Edit Game</h1>
                <form action="" method="post" enctype="multipart/form-data">
                    <label class="label" for="nama">nama</label>
                    <input required class="input" type="text" value="<?= $user['nama'] ?>" name="nama" id="nama">

                    <label class="label" for="genre">genre</label>
                    <input required class="input" type="text" value="<?= $user['genre'] ?>" name="genre" id="genre">
                    
                    <label class="label" for="harga">harga</label>
                    <input required class="input" type="number" value="<?= $user['harga'] ?>" name="harga" id="harga">
                    
                    <label class="label" for="rating">rating</label>
                    <input required class="input" type="text" value="<?= $user['rating'] ?>" name="rating" id="rating">
                    
                    <label class="label" for="gambar">gambar</label>
                    <input class="input" type="file" name="gambar" id="gambar">
                    <p>Gambar saat ini: </p>
                    <img src="image.php?id=<?= $_GET['id'] ?>" alt="" width="400px">
                    
                    <input hidden class="input" type="text" value="<?= $user['type_img'] ?>" name="type_img" id="gambar">

                    <button class="button" type="submit" name="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>