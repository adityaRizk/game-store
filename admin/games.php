<?php
require "../auth/auth.php";
require "Game.php";
$auth = new Auth;

if($auth->cekLogin()){
    $auth->cekRole('admin');
}else{
    header("Location: ../auth/login.php");
}

if(isset($_POST['logout'])){
    $auth->logout();
}

$i = 1;
$game = new Game;
$games = $game->read();

if(isset($_POST['submit'])){
    $game->create();
    header('location: games.php');
}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Games</title>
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
                        <th>Gambar</th>
                        <th>Name</th>
                        <th>Genre</th>
                        <th>Harga</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>

                        <?php foreach($games as $game){ ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><img src="image.php?id=<?= $game['id'] ?>" alt="ini cover game" height="150px"></td>
                                <td><?= $game['nama']; ?></td>
                                <td><?= $game['genre']; ?></td>
                                <td><?= $game['harga']; ?></td>
                                <td><?= $game['rating']; ?></td>
                                <td class="aksi" width='200px'>
                                        <a href="editGame.php?id=<?= $game['id'] ?>"  class="button-edit">edit</a>
                                        <a href="deleteGame.php?id=<?= $game['id'] ?>" class="button-delete" onclick="confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php }?>
                </table>
            </div>
            <div class="create">
                <form action="" method="post" enctype="multipart/form-data">
                    <label class="label" for="nama">nama</label>
                    <input required class="input" type="text" name="nama" id="nama">

                    <label class="label" for="genre">genre</label>
                    <input required class="input" type="text" name="genre" id="genre">
                    
                    <label class="label" for="harga">harga</label>
                    <input required class="input" type="text" name="harga" id="harga">
                    
                    <label class="label" for="rating">rating</label>
                    <input required class="input" type="text" name="rating" id="rating">
                    
                    <label class="label" for="gambar">gambar</label>
                    <input required class="input" type="file" name="gambar" id="gambar">
                    
                    <button class="button" type="submit" name="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>