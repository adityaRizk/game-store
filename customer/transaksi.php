<?php
require "../auth/auth.php";
require "class/Game.php";

$auth = new Auth;

$game = new Game;

$game->transaksi($_GET['id']);

if($auth->cekLogin()){
    $auth->cekRole('customer');
}else{
    header("Location: ../auth/login.php");
}


?>