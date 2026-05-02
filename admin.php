<?php include 'koneksi.php'; if($_SESSION['role']!='admin') header('Location:login.php'); ?>
<link rel='stylesheet' href='style.css'>
<div class='box'><h2>Dashboard Admin</h2>
<p><a href='barang.php'>Kelola Barang</a> | <a href='tampil_transaksi.php'>Laporan</a> | <a href='logout.php'>Logout</a></p>
</div>