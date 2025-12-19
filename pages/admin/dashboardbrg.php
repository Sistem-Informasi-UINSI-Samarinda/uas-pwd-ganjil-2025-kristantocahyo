<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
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
    <h2>admin kopi senja muda</h2>
    <ul>
      <li><a href="#">Dashboard</a></li>
      <li><a href="#">User</a></li>
      <li><a href="tambahbrg.php">tambah kopi</a></li>
      <li><a href="#">sejarah coffe</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header>
      <h1>Selamat Datang,kristanto <?php echo $_SESSION['nama_lengkap']; ?>!</h1>
      <p>bapak sedang berada di halaman khusus admin kopi senja muda.</p>
      <!-- <button>☰ Menu</button> -->
    </header>

    <section class="cards">
      <div class="card">
        <h3>Total Pengguna</h3>
        <p>07</p>
      </div>
      <div class="card">
        <h3>Total barang</h3>
        <p>45</p>
      </div>
      <div class="card">
        <h3>Total omset</h3>
        <p>1.000.000.000</p>
      </div>
     
    </section>
  </div>

</body>
</html>