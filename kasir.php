<?php include 'koneksi.php'; if($_SESSION['role']!='kasir' && $_SESSION['role']!='admin') header('Location:login.php'); ?>
<link rel='stylesheet' href='style.css'>
<div class='box'>
<h2>Transaksi Multi Barang</h2>
<form method='post' action='proses_transaksi.php'>
<label>Pilih Barang</label>
<select id='barangSelect'>
<option value=''>-- Pilih Barang --</option>
<?php $q=mysqli_query($conn,"SELECT * FROM barang"); while($b=mysqli_fetch_assoc($q)){ ?>
<option value='<?= $b['id_barang'] ?>' data-nama='<?= $b['nama_barang'] ?>' data-harga='<?= $b['harga'] ?>'><?= $b['nama_barang'] ?> - Rp <?= number_format($b['harga']) ?></option>
<?php } ?>
</select>
<button type='button' onclick='tambahBarang()'>+ Tambah</button>
<div id='keranjang'></div>
<input type='hidden' name='total' id='total'>
<input type='number' name='diskon' placeholder='Diskon %' value='0'>
<input type='number' name='bayar' placeholder='Bayar' required>
<button type='submit'>Proses</button></form>
<p><a href='tampil_transaksi.php'>Riwayat</a> | <a href='logout.php'>Logout</a></p></div>
<script>
let grandTotal=0;
function tambahBarang(){
 let s=document.getElementById('barangSelect'); let o=s.options[s.selectedIndex]; if(!o.value)return;
 let id=o.value,nama=o.dataset.nama,harga=parseInt(o.dataset.harga);
 let wrap=document.createElement('div'); wrap.innerHTML=`<p>${nama} - Rp ${harga.toLocaleString()} x <input type='number' name='qty[${id}]' value='1' min='1' onchange='hitungTotal()'></p><input type='hidden' name='hargaItem[${id}]' value='${harga}'>`;
 document.getElementById('keranjang').appendChild(wrap); hitungTotal();
}
function hitungTotal(){grandTotal=0;document.querySelectorAll("input[name^='qty']").forEach(q=>{let id=q.name.match(/\[(.*?)\]/)[1];let h=document.querySelector(`input[name='hargaItem[${id}]']`).value;grandTotal+=parseInt(q.value)*parseInt(h);});document.getElementById('total').value=grandTotal;}
</script>