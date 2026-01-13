<?php
// koneksi.php
$host    = 'localhost';
$user    = 'root'; //ganti dengan username data base kamu
$pass    = ''; //ganti dengan password database kamu
$db_name = 'ainur';

$koneksi = new mysqli($host, $user, $pass, $db_name);

if ($koneksi->connect_error){
    die("Koneksi gagal: " . $koneksi->connect_error);
}

//data admin sederhana(untuk keperluan tutorial)
//DI LINGKUNGAN PRODUKSI, GUNAKAN TABEL USER DAN HASHING PASSWORD!
define('ADMIN_USER', 'ainur');
define('ADMIN_PASS', '12345'); //Ganti dengan password yang lebih 