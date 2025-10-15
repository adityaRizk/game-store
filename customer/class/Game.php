<?php
require "../conn.php";

class Game{
    public function read(){
        global $conn;

        $query = $conn->query("select * from game");
        $games = [];

        while($row = mysqli_fetch_assoc($query)){
            $games[] = $row;
        }

        return $games;
    }

    public function show($id){
        global $conn;
        $query = $conn->query("select * from game where id = $id");
        
        return mysqli_fetch_assoc($query);
    }

    public function transaksi($id){
        global $conn;
        $id_user = $_SESSION['id'];
        $id_game = $id;
        $tanggal = date('Y-m-d');
        
        $conn->query("insert into transaksi values (NULL , $id_user, $id_game, '$tanggal')");
        $conn->query("insert into library values (NULL   , $id_user, $id_game, false)");
        header("Location: index.php");

    }

    public function masukKeranjang($id){
        global $conn;
        $id_user = $_SESSION['id'];
        $id_game = $id;

        $conn->query("insert into cart values (NULL   , $id_user, $id_game)");
        header("Location: index.php");
    }

    public function keranjang(){
        global $conn;
        $id = $_SESSION['id'];
        $query = $conn->query("select *, cart.id from cart inner join game on cart.id_game = game.id  where cart.id_user = $id");
        $games = [];
        while($game = mysqli_fetch_assoc($query)){
            $games[] = $game;
        }
            // var_dump($games);
            // die;
        return $games;
    }
    
    public function hapusKeranjang($id){
        global $conn;
        
        $conn->query("delete from cart where `cart`.`id` = $id");
        header("Location: keranjang.php");
            
    }
    
    public function library(){
        global $conn;
        $id = $_SESSION['id'];
        $query = $conn->query("select * from library inner join game on library.id_game = game.id inner join users on library.id_user = users.id where library.id_user = $id");
        $games = [];
        while($game = mysqli_fetch_assoc($query)){
            $games[] = $game;
        }
            // var_dump($games);
            // die;
        return $games;
    }
}


?>