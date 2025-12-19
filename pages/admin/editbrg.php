<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$tes = "SELECT * FROM barang";
$jenis = mysqli_query($conn, $tes);

if(isset($_GET['id'])){
    $id_roti = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$id_roti'");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "<script>
            alert('Data roti tidak ditemukan!');
            window.location.href='roti.php';
        </script>";
        exit();
    }
} else {
    echo "<script>
        alert('ID roti tidak ditemukan!');
        window.location.href='roti.php';
    </script>";
    exit();
}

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
      <li><a href="roti.php">Menu Utama</a></li>
      <li><a href="tambahbrg.php">nama barang</a></li>
      <li><a href="#">sejarah coffee</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <section class="cards">
                    <form action="" method="POST" enctype="multipart/form-data">
                <label for="">Nama kopi</label> <br>
                <input type="text" name="nama_barang" value="<?php echo $data['nama_barang'] ?>" placeholder="isikan nama barang" required>
                <br>
                <br>
            
                <label for="">harga kopi</label> <br>
                <textarea name="harga_barang" rows="15" cols="70"><?php echo $data['harga_barang'] ?></textarea>
                <br>
                <br>

                <label for="">Gambar kopi</label> <br>
                <img src="../../uploads/<?= $data['gambar_barang'] ?>" width="120">
                <input type="file" name="gambar_barang" >

                <br>
                <br>
                <button type="submit" name="simpan">Simpan barang</button>
            </form>
    </section>
  </div>
<?php 

if (isset($_POST['simpan'])) {

    $nama_barang  = $_POST['nama_barang'];
    $harga_barang = $_POST['harga_barang'];

    // jika upload gambar baru
    if (!empty($_FILES['gambar_barang']['name'])) {

        $gambar = $_FILES['gambar_barang']['name'];
        $tmp    = $_FILES['gambar_barang']['tmp_name'];
        $folder = '../../uploads/';
        $nama_file = uniqid() . '_' . $gambar;

        move_uploaded_file($tmp, $folder . $nama_file);

        $query = "
            UPDATE barang SET
                nama_barang   = '$nama_barang',
                harga_barang  = '$harga_barang',
                gambar_barang = '$nama_file'
            WHERE id_barang = '$id_roti'
        ";

    } else {

        // jika tidak ganti gambar
        $query = "
            UPDATE barang SET
                nama_barang  = '$nama_barang',
                harga_barang = '$harga_barang'
            WHERE id_barang = '$id_roti'
        ";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: barang.php");
        exit();
    } else {
        echo "Gagal update data: " . mysqli_error($conn);
    }
}

?>

</body>
</html>