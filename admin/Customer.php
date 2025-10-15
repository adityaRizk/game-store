<?php

require "../conn.php";

class Customer{

    public function read(){
        global $conn;

        $query = $conn->query("select * from users");
        $users = [];

        while($row = mysqli_fetch_assoc($query)){
            $users[] = $row;
        }

        return $users;

    }

    public function create(){
        global $conn;

        $username= $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $role = $_POST['role'];

        $user = $conn->query("select username from users where username = '$username'");
        if($user->num_rows != 0){
            echo "Username sudah digunakan";
        }else{
            $conn->query("INSERT INTO users VALUES (NULL ,'$username','$password','$email','$role') ");
        }
    }

    public function edit($id){
        global $conn;

        $username= $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $role = $_POST['role'];

        $user = $conn->query("update users set
        username = '$username',
        password = '$password',
        email = '$email',
        role = '$role' where id = '$id'");
        
        return true;
    }

    public function delete($id){
        global $conn;

        $conn->query("DELETE FROM users WHERE `users`.`id` = $id");
        header("Location: index.php");
    }

    public function show($id){
        global $conn;
        $query = $conn->query("select * from users where id = $id");
        
        return mysqli_fetch_assoc($query);
    }

}

?>
