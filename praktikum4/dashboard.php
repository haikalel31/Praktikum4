<?php
session_start();

if (!isset($_SESSION['data_keuangan'])) {
    $_SESSION['data_keuangan'] = [];
}

if (isset($_POST['submit'])) {
    $nama_usaha = $_POST['nama_usaha'];
    $jenis = $_POST['jenis'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    $data = [
        "nama_usaha" => $nama_usaha,
        "jenis" => $jenis,
        "jumlah" => $jumlah,
        "keterangan" => $keterangan
    ];

    $_SESSION['data_keuangan'][] = $data;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>FINBISKU - Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background-color: #fff3e0;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: orange;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .container {
            width: 80%;
            margin: auto;
            margin-top: 20px;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px 0;
        }
        button {
            background-color: orange;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            cursor: pointer;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: orange;
            color: white;
        }
    </style>
</head>
<body>

<header>
    <h1>FINBISKU - Manajemen Keuangan UMKM</h1>
</header>

<div class="container">

    <!-- FORM INPUT (CREATE) -->
    <form method="POST">
        <h2>Input Data Keuangan</h2>

        <label>Nama Usaha</label>
        <input type="text" name="nama_usaha" required>

        <label>Jenis Transaksi</label>
        <select name="jenis">
            <option value="Pemasukan">Pemasukan</option>
            <option value="Pengeluaran">Pengeluaran</option>
        </select>

        <label>Jumlah (Rp)</label>
        <input type="number" name="jumlah" required>

        <label>Keterangan</label>
        <input type="text" name="keterangan">

        <button type="submit" name="submit">Simpan</button>
    </form>

    <!-- TABEL DATA (READ) -->
    <h2>Data Keuangan</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Usaha</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>

        <?php
        if (!empty($_SESSION['data_keuangan'])) {
            $no = 1;
            foreach ($_SESSION['data_keuangan'] as $row) {
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama_usaha']."</td>
                        <td>".$row['jenis']."</td>
                        <td>Rp ".number_format($row['jumlah'], 0, ',', '.')."</td>
                        <td>".$row['keterangan']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Belum ada data</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>