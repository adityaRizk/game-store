<?php
require 'class/Game.php';
$game = new Game;
$obj = $game->show($_GET['id']);
header("Content-Type: " . $obj['type_img']);
echo $obj['gambar'];

?>