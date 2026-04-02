<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

// Create: Tambah Data
if (isset($_POST['tambah'])) {
    $tgl = $_POST['tanggal'];
    $ket = $_POST['keterangan'];
    $jns = $_POST['jenis'];
    $jml = $_POST['jumlah'];
    mysqli_query($conn, "INSERT INTO transaksi VALUES('', '$tgl', '$ket', '$jns', '$jml')");
}

// Delete: Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id = $id");
    header("Location: dashboard.php");
}

// Read: Ambil Data
$data = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard FINBISKU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">FINBISKU - Manajemen Keuangan UMKM</span>
        </div>
    </nav>

    <div class="container mt-4">
        <h4>Input Transaksi Baru</h4>
        <form method="POST" class="row g-3 mb-5 border p-3 rounded bg-light shadow-sm">
            <div class="col-md-2">
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="col-md-4">
                <input type="text" name="keterangan" class="form-control" placeholder="Keterangan (Contoh: Jual Bakso)" required>
            </div>
            <div class="col-md-2">
                <select name="jenis" class="form-control">
                    <option value="Masuk">Masuk</option>
                    <option value="Keluar">Keluar</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="jumlah" class="form-control" placeholder="Jumlah (Rp)" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="tambah" class="btn btn-success w-100">Simpan</button>
            </div>
        </form>

        <h4>Daftar Arus Kas</h4>
        <table class="table table-striped table-bordered shadow-sm">
            <thead class="table-dark text-center">
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $row['tanggal']; ?></td>
                    <td><?= $row['keterangan']; ?></td>
                    <td class="text-center">
                        <span class="badge <?= $row['jenis'] == 'Masuk' ? 'bg-info' : 'bg-warning' ?>">
                            <?= $row['jenis']; ?>
                        </span>
                    </td>
                    <td class="text-end">Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                    <td class="text-center">
                        <a href="dashboard.php?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>