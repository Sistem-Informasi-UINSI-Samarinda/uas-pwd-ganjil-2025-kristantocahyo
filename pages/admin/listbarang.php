<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

$kategori = "SELECT * FROM list_barang";
$tampilkategori = mysqli_query($conn, $kategori);

?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/css/adminstyle.css">
</head>
<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="dashboardbrg.php">Dashboard</a></li>
      <li><a href="#">User</a></li>
      <li><a href="tambahbrg.php">tambah kopi</a></li>
      <li><a href="#">sejarah coffe</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header>
      <a href="listbarang.php">+ tambah Kategori</a>
      <a href="listbarang.php"><- Kembali</a>
    </header>

    <section class="cards">
        <div class="card">
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $no = 1;
                while($row = mysqli_fetch_assoc($tampilkategori)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_kategori'] ?></td>
                    <td><?php echo $row['created_at'] ?></td>
                    <td>
                        <p>

                          <a href="editbrg.php?id=<?= $row['id_barangi'] ?>">Edit</a> |
                        </p>
                        <a href="hapuskategori.php?id=<?php echo $row['id_kategori'] ?>" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                    </td>
                </tr>

                <?php } ?>
            </table>
        </div>
    </section>
  </div>

</body>
</html>