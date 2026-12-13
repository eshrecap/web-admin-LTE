<?php
include'koneksi.php';
$tgl=date('Y-m-d');
session_start();

if(isset($_SESSION['sesi'])){
	include'admin.php';
}else {
	echo "<script>
		alert('Anda Harus Login Dahulu!');
	</script>";
	header('location:login.php');
}
?>