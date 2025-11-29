<?php
$conn = mysqli_connect("localhost", "root", "", "toko_buku");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Buat tabel user jika belum ada
$queryUser = "CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($conn, $queryUser)) {
    echo "Tabel 'user' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel 'user': " . mysqli_error($conn) . "<br>";
}

// Buat tabel buku jika belum ada
$queryBuku = "CREATE TABLE IF NOT EXISTS Buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_buku VARCHAR(20) NOT NULL,
    nama_buku VARCHAR(100) NOT NULL,
    jenis_buku VARCHAR(50) NOT NULL,
    tahun_terbit VARCHAR(4) NOT NULL,
    kategori_buku VARCHAR(50) NOT NULL,
    gambar VARCHAR(100) NOT NULL
)";

if (mysqli_query($conn, $queryBuku)) {
    echo "Tabel 'Buku' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel 'Buku': " . mysqli_error($conn) . "<br>";
}

// Buat tabel kategori
$queryKategori = "CREATE TABLE IF NOT EXISTS kategori (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
)";

if (mysqli_query($conn, $queryKategori)) {
    echo "Tabel 'kategori' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel 'kategori': " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
