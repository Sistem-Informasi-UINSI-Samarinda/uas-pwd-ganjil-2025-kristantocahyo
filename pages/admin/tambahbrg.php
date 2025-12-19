<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$tes = "SELECT * FROM barang";
$kategori = mysqli_query($conn, $tes);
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
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header>
        <a href="listbarang.php">+ List barang</a>
        <a href="tambahbrg.php">+ Tambah Barang</a>
    </header>

    <section class="cards">
        <div class="card">
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="">nama barang</label> <br>
                <input type="text" name="nama_barang" placeholder="isikan nama barang" required>
                <br>
                <br>

                <br>
                <br>
                <!-- <label for="">Tanggal penambahan barang</label> <br>
                <input type="date" name="tanggal_berita"> -->
                <br>
                <br>

                <label for="">Harga barang</label><br>
                <input type="number" name="harga_barang" required>

                <br>
                <br>

                <label for="">Gambar barang</label> <br>
                <input type="file" name="gambar_barang">

                <br>
                <br>
                <button type="submit" name="simpan">Simpan barang</button>
            </form>
        </div>
    </section>
  </div>

<?php 
    if(isset($_POST['simpan'])){
        // $id_kategori = $_POST['id_kategori'];
        $nama_barang  = $_POST['nama_barang'];
        $harga_barang = $_POST['harga_barang'];
        // $tanggal_berita = $_POST['tanggal_berita'];

        // Upload File
        $gambar = $_FILES['gambar_barang']['name'];
        $tmp = $_FILES['gambar_barang']['tmp_name'];
        $folder = '../../uploads/';

        // agar nama file unique
        $foto_berita = uniqid() .  "_" . $gambar;

        // opsional
        if($_FILES['gambar_barang']['error'] !== UPLOAD_ERR_OK){
            echo "ERROR UPLOAD GAMBAR, KODE: ". $_FILES['gambar_barang']['error'];
        }
        // eksekusi Upload
        move_uploaded_file($tmp, $folder . $foto_berita);

        $query = "
        INSERT INTO barang (nama_barang, harga_barang, gambar_barang)
        VALUES ('$judul_berita', '$isi_berita', '$foto_berita')
        ";

        if(mysqli_query($conn, $query)){
            echo "<script>
                alert('foto Telah di unggah');
                window.location.href='barang.php';
            </script>";
        }
        else{
             echo "<script>
                alert('Berita Gagal di unggah');
                window.location.href='barang.php';
            </script>";
        }
    }
?>

</body>
</html>