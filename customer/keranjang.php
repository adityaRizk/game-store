<?php
require "../auth/auth.php";
require "class/Game.php";

$auth = new Auth;

$game = new Game;
$games = $game->keranjang();

if($auth->cekLogin()){
    $auth->cekRole('customer');
}else{
    header("Location: ../auth/login.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../nav.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php require '../nav.php' ?>
        <div class="content">
            <h1 >Halaman keranjang customer</h1>
            <div class="games">
                <?php foreach($games as $data){ ?>
                    <div class="card">
                        <div class="img">
                            <img src="image.php?id=<?= $data['id_game'] ?>" alt="ini cover game" class="cover">
                        </div>
                        <div class="data">
                            <p class="nama"><?= $data['nama'] ?></p>
                            <p class="genre"><?= $data['genre'] ?></p>
                            <p class="harga">Rp. <?= $data['harga'] ?></p>
                            <div class="transaksi">
                                <a href="transaksi.php?id=<?= $data['id_game'] ?>" class="beli">Beli</a>
                                <a href="hapusKeranjang.php?id=<?= $data['id'] ?>" class="beli">Hapus</a>
                            </div>
                        </div>
                    </div>
                <?php }; ?>
            </div>
        </div>
    </div>
</body>
</html>