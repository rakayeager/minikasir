<?php include 'koneksi.php'; if($_SESSION['role']!='admin') header('Location:login.php');
if(isset($_POST['nama'])){
$n=$_POST['nama'];$h=$_POST['harga'];$s=$_POST['stok'];
mysqli_query($conn,"INSERT INTO barang(nama_barang,harga,stok) VALUES('$n','$h','$s')");
}
?>
<link rel='stylesheet' href='style.css'>
<div class='box'>
<h2>Data Barang</h2>
<form method='post'>
<input name='nama' placeholder='Nama Barang' required>
<input type='number' name='harga' placeholder='Harga' required>
<input type='number' name='stok' placeholder='Stok' required>
<button>Simpan</button></form>
<table><tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php $d=mysqli_query($conn,'SELECT * FROM barang'); while($r=mysqli_fetch_assoc($d)){ ?>
<tr><td><?= $r['nama_barang'] ?></td><td><?= $r['harga'] ?></td><td><?= $r['stok'] ?></td><td><a href='hapus_barang.php?id=<?= $r['id_barang'] ?>'>Hapus</a></td></tr>
<?php } ?></table><br><a href='admin.php'>Kembali</a></div>