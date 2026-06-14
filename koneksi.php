<?php
$host = "localhost";
$user = "root"; // Sesuaikan jika Anda menggunakan username lain
$pass = "";     // Kosongkan jika menggunakan XAMPP bawaan
$db   = "db_kontrak"; // Nama database yang dibuat di langkah 1

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>