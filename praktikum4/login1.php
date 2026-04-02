<?php
include 'finbisku.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM login WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        echo "<script>
            alert('LOGIN BERHASIL SELAMAT DATANG $email');
            window.location.href ='index.php';
            </script>";
        } else {
        echo "<script>
            alert('Email atau Password Salah!');
            window.history.back();
            </script>";
        }
    }

?>