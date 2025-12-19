<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "DELETE FROM barang WHERE id_barang = '$id'";

    // jika berhasil hapus
    if(mysqli_query($conn, $query)){
        header("Location: barang.php");
        exit();
    }
    // jika gagal hapus
    else{
        header("Location: barang.php");
        exit();
    }
} else{
    // Jika id kategori tidak ditemukan
    header("Location: barang.php");
        exit();
}

?>