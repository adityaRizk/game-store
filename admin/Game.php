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

    public function create(){
        global $conn;

        $nama= $_POST['nama'];
        $genre = $_POST['genre'];
        $harga = $_POST['harga'];
        $rating = $_POST['rating'];
        $gambar = addslashes(file_get_contents($_FILES['gambar']['tmp_name']));
        $type = $_FILES['gambar']['type'];
        $size = $_FILES['gambar']['size'];
        
        $game = $conn->query("select nama from game where nama = '$nama'");
        if($game->num_rows != 0){
            echo "nama sudah digunakan";
        }else{
            if($type == "image/jpg" or $type == "image/png" or $type == "image/jpeg" and $size < 2000000){
                $conn->query("INSERT INTO game VALUES (NULL ,'$gambar','$nama','$genre','$harga','$rating','$type')");
            }else{
                return false;
            }

        }
    }

    public function edit($id){
        global $conn;

        $nama= $_POST['nama'];
        $genre = $_POST['genre'];
        $harga = $_POST['harga'];
        $rating = $_POST['rating'];
        // $gambar = addslashes(file_get_contents($_FILES['old_image']));
        // $type = $_POST['type_img'];
        if(isset($_FILES['gambar'])){
            $gambar = addslashes(file_get_contents($_FILES['gambar']['tmp_name']));
            $type = $_FILES['gambar']['type'];
            $size = $_FILES['gambar']['size'];
        }

        $game = $conn->query("select nama from game where nama = '$nama'");
        if($game->num_rows != 0){
            echo "nama sudah digunakan";
        }else{
            if($type == "image/jpg" or $type == "image/png" or $type == "image/jpeg" and $size < 2000000){
                $game = $conn->query("update game set
                nama = '$nama',
                genre = '$genre',
                harga = '$harga',
                rating = '$rating',
                gambar = '$gambar',
                type_img = '$type' where id = '$id'");        
            }else{
                return false;
            }
            
        }
    }

    public function delete($id){
        global $conn;

        $conn->query("DELETE FROM game WHERE `game`.`id` = $id");
        header("Location: games.php");
    }

    public function show($id){
        global $conn;
        $query = $conn->query("select * from game where id = $id");
        
        return mysqli_fetch_assoc($query);
    }

    public function transaksi(){
        global $conn;
        $query = $conn->query("SELECT SUM(game.harga) AS y, game.nama as label FROM transaksi JOIN game ON transaksi.id_game = game.id GROUP BY game.nama ");
        $games = [];
        while($game = mysqli_fetch_assoc($query)){
            $games[] = $game;
        }   
            // echo json_encode($games, JSON_NUMERIC_CHECK);
            // var_dump($games);
            // die;
        return $games;
    }

}

?>
