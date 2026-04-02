<?php
session_start();
include 'koneksi.php'; // file koneksi ke database

// Ambil data dari form signup
$nama             = $_POST['nama'];
$email            = $_POST['email'];
$no_handphone     = $_POST['no_handphone'];
$password         = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validasi: pastikan password dan konfirmasi cocok
if ($password !== $confirm_password) {
    echo "Password dan konfirmasi password tidak cocok!";
    exit;
}

// Enkripsi password (sangat dianjurkan!)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah email sudah terdaftar
$sql_check_email = "SELECT * FROM customer WHERE email = ?";
$stmt_check_email = mysqli_prepare($conn, $sql_check_email);
mysqli_stmt_bind_param($stmt_check_email, "s", $email);
mysqli_stmt_execute($stmt_check_email);
$result_check_email = mysqli_stmt_get_result($stmt_check_email);
if (mysqli_num_rows($result_check_email) > 0) {
    echo "Email sudah terdaftar!";
    exit;
}

// Query simpan ke database (tanpa menyimpan confirm_password)
$query_sql = "INSERT INTO customer (nama, email, no_handphone, password)
              VALUES (?, ?, ?, ?)";

// Siapkan pernyataan
$stmt = mysqli_prepare($conn, $query_sql);

// Bind parameter
mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $no_handphone, $hashed_password);

// Eksekusi pernyataan
if (mysqli_stmt_execute($stmt)) {
    header("Location: login.html"); // redirect ke halaman login
    exit;
} else {
    echo "Pendaftaran Gagal: Terjadi kesalahan saat menyimpan data.";
}
?>
