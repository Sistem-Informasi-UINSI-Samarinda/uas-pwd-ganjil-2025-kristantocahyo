<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../../config/koneksi.php';

// ambil data barang
$query = mysqli_query($conn, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>List Barang</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: white;
        }
        img {
            border-radius: 6px;
        }
        .top-action {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="content">
    <div class="top-action">
        <a href="tambahbrg.php">+ Tambah kopi</a>
        <a href="barang.php">&larr; Kembali</a>
    </div>

    <h2>List Barang</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>nama kopi</th>
                <th>Gambar Produk</th>
                <th>harga</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['judul']); ?></td>
                <td>
                    <img src="../../uploads/<?= htmlspecialchars($row['gambar']); ?>" width="80">
                </td>
                <td>
                    <a href="editbrg.php?id=<?= $row['id_barang']; ?>">EDIT</a> |
                    <a href="hapusbrg.php?id=<?= $row['id_barang']; ?>" onclick="return confirm('Yakin ingin menghapus?')">HAPUS</a>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="4">Data barang belum ada</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
