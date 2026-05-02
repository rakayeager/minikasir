<?php include 'koneksi.php';
$user=$_POST['username']; $pass=MD5($_POST['password']);
$q=mysqli_query($conn,"SELECT * FROM users WHERE username='$user' AND password='$pass'");
if(mysqli_num_rows($q)>0){$d=mysqli_fetch_assoc($q); $_SESSION['id_user']=$d['id_user']; $_SESSION['role']=$d['role']; header('Location: '.($d['role']=='admin'?'admin.php':'kasir.php'));} else echo 'Login gagal';