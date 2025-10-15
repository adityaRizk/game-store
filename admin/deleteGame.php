<?php
require 'Game.php'; 

$game = new Game;
$game->delete($_GET['id']);

?>