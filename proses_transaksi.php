<?php include 'koneksi.php';
function hitungDiskon($harga,$diskon){ return $harga-($harga*$diskon/100); }
$total=(int)$_POST['total'];
$diskon=(int)$_POST['diskon'];
$bayar=(int)$_POST['bayar'];
$totalAkhir=hitungDiskon($total,$diskon);
if($bayar<$totalAkhir) die('Uang bayar kurang');
$kembalian=$bayar-$totalAkhir;
$id=$_SESSION['id_user'];
mysqli_query($conn,"INSERT INTO transaksi(total,bayar,kembalian,user_id) VALUES('$totalAkhir','$bayar','$kembalian','$id')");
echo "<link rel='stylesheet' href='style.css'><div class='box'><h2>Transaksi Berhasil</h2><p>Total: Rp ".number_format($totalAkhir)."</p><p>Kembalian: Rp ".number_format($kembalian)."</p><a href='kasir.php'>Kembali</a></div>";
?>