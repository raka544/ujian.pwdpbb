<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "Table 'urs.kelas.namaanda.tbl_namaanda2' doesn't exist"; // ganti sesuai instruksi

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
