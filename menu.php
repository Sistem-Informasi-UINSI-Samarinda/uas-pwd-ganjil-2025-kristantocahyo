<?php
include 'config/koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM barang");
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>menu</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>kopi senja muda</h1>
        <nav>
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="hamburger">&#9776;</label>
        <ul>
            <li>
                <a href="index.php">Home</a>
            </li>
            <li>
                <a href="menu.php">Menu</a>
            </li>
            <li>
                <a href="about.php">Tentang</a>
            </li>
            <li>
                <a href="contact.php">Kontak</a>
            </li>
        </ul>
    </nav>
</header>
<h4>pilihan menu yg tersedia</h4>
        <div class="menu">
    <?php while($row = mysqli_fetch_assoc($query)) : ?>
        <div class="menu-card">
            <img src="uploads/<?= $row['gambar_barang']; ?>">
            <p><?= $row['nama_barang']; ?></p>
            <p>Rp <?= number_format($row['harga_barang'], 0, ',', '.'); ?></p>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
