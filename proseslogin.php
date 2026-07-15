<?php

include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query) > 0){

    header("Location: dashboard.php");

}else{

    echo "<script>
    alert('Username atau Password Salah!');
    window.location='index.php';
    </script>";

}

?>