<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$ambilberita = "select * from barang";
$berita = mysqli_query($conn, $ambilberita);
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
    <h2>Admin kopi senja muda</h2>
    <ul>
      <li><a href="dashboardbrg.php">Dashboard</a></li>
      <li><a href="#">User</a></li>
      <li><a href="tambahbrg.php">tambah kopi</a></li>
      <li><a href="#">sejarah coffee</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header>
      <a href="barang.php">List barang</a>
      <a href="tambahbrg.php">+ Tambah kopi</a>
    </header>

    <section class="cards">
      <div class="card">
        <table>
          <tr>
            <th>No</th>
            <th>nama kopi</th>
            <th>gambar produk</th>
            <th>keterangan edit | hapus</th>
          </tr>
          <?php 
          $no = 1;
          if(mysqli_num_rows($berita) > 0){
            while($row = mysqli_fetch_assoc($berita)){ 
          ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td>
              <img src="../../uploads/<?= $row['gambar_barang']; ?>" alt="" width="80">
            </td>
            <td>
              <a href="editbrg.php?id=<?= $row['id_barang']; ?>">EDIT</a> |
              <a href="hpusbrg.php?id=<?= $row['id_barang']; ?>" 
                onclick="return confirm('Yakin ingin menghapus data ini?')">
                HAPUS
            </td>
          </tr>
          <?php   
            }
          } ?>
        </table>
      </div>
     
    </section>
  </div>

</body>
</html>