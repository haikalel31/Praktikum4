<?php
include 'finbisku.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Validasi password
    if ($password != $konfirmasi_password) {
        echo "<script>
            alert('Password tidak sama!');
            window.history.back();
        </script>";
        exit();
    }

    // Simpan ke database
    $query = "INSERT INTO login (email, password) 
              VALUES ('$email', '$password')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('REGISTRASI BERHASIL SILAHKAN LOGIN.');
            window.location.href = 'loginfinbisku.html';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>