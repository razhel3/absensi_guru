<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location:login.php");
}
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $cek = mysqli_query($conn, "SELECT * FROM admin 
                                WHERE username='$user' 
                                AND password='$pass'");

    if(mysqli_num_rows($cek) > 0){
        $_SESSION['login'] = true;
        header("location:index.php");
    } else {
        echo "<script>alert('Login gagal!');</script>";
    }
}
?>

<form method="POST">
    <h2>Login Admin</h2>
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button name="login">Login</button>
</form>