<?php
// Informasi koneksi
$servername = "localhost:3307"; // Sesuaikan dengan port database Anda
$database = "patner outdoor"; // Nama database yang benar
$username = "root";
$password = "";

// Membuat koneksi
$conn = mysqli_connect($servername, $username, $password, $database);

// Cek koneksi berhasil atau tidak
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
