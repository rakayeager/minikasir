<?php include 'koneksi.php'; ?>
<link rel='stylesheet' href='style.css'>
<div class='box'><h2>Laporan Transaksi</h2><table>
<tr><th>Tanggal</th><th>Total</th><th>Bayar</th><th>Kembalian</th></tr>
<?php $q=mysqli_query($conn,'SELECT * FROM transaksi ORDER BY id_transaksi DESC'); while($r=mysqli_fetch_assoc($q)){ ?>
<tr><td><?= $r['tanggal'] ?></td><td><?= $r['total'] ?></td><td><?= $r['bayar'] ?></td><td><?= $r['kembalian'] ?></td></tr>
<?php } ?></table></div>