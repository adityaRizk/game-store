<?php
session_start();
require "../conn.php";

class Auth{
    public function register(){
        global $conn;

        $username= $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];

        $user = $conn->query("select username from users where username = '$username'");
        if($user->num_rows != 0){
            echo "Username sudah digunakan";
        }else{
            $conn->query("INSERT INTO users VALUES (NULL ,'$username','$password','$email','customer') ");
            header("Location: login.php");
        }
    }

    public function login(){
        global $conn;
        $username= $_POST['username'];
        $password = $_POST['password'];

        $user = $conn->query("select * from users where username = '$username'");
        $result = mysqli_fetch_assoc($user);
        if($user->num_rows == 0){
            return "Akun tidak ditemukan";
        }else{
            if($result['password'] == $password){
                $_SESSION['login']= true;
                $_SESSION['id'] = $result['id'];
                $_SESSION['username'] = $result['username'];
                $_SESSION['role'] = $result['role'];

                header("Location: ../".$result['role']."/index".".php");
            }else{
                return "Katasandi salah";
            }
        }
    }

    public function logout(){
        if(isset($_SESSION['login'])){
            var_dump($_SESSION);
            session_unset();
            header("Location: ../auth/login.php");
        }
    }

    public function cekLogin(){
        if(!isset($_SESSION['login'])){
            return false;
        }
        return true;
    }

    public function cekRole($role){
        global $conn;
        $username = $_SESSION['username'];
        $user = $conn->query("select * from users where username = '$username'");
        $result = mysqli_fetch_assoc($user);
        // var_dump($result['role']);
        if($result["role"] != $role){
            echo "salah";
            header("Location: ../".$result["role"]."/index.php");
        }
    }
}
?>