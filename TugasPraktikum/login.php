<?php
include 'koneksi.php'; // Pastikan file koneksi.php sudah benar

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Mengambil data user berdasarkan username
    $query  = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    $row    = mysqli_fetch_assoc($result);

    if ($row) {
        // Cek password (menggunakan teks biasa/plain text agar lebih simpel untuk tugas)
        // Jika di database kamu di-hash, gunakan: password_verify($password, $row['password'])
        if ($password == $row['password']) {
            // Langsung pindah ke halaman dashboard jika berhasil
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - FINBISKU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="text-center">Login FINBISKU</h3>
                        
                        <?php if (isset($error)) : ?>
                            <div class="alert alert-danger text-center" style="font-size: 14px;">
                                <?= $error; ?>
                            </div>
                        <?php endif; ?>

                       <form action="dashboard.php" method="POST">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    
    <p class="text-center mt-3">
        Belum punya akun? <a href="signup.php">Daftar di sini</a>
    </p>
</form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>