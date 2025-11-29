<?php
$conn = mysqli_connect("localhost", "root", "", "toko_buku");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 1. Fix Image Directory
$imgDir = "img";
if (!file_exists($imgDir)) {
    if (mkdir($imgDir, 0777, true)) {
        echo "Folder 'img' berhasil dibuat.<br>";
    } else {
        echo "Gagal membuat folder 'img'.<br>";
    }
} else {
    echo "Folder 'img' sudah ada.<br>";
}

// 2. Fix Buku Table Schema (Drop and Re-create)
// We drop it to ensure it matches our code exactly (removing columns with spaces like 'nama Buku')
$dropQuery = "DROP TABLE IF EXISTS Buku";
if (mysqli_query($conn, $dropQuery)) {
    echo "Tabel 'Buku' lama berhasil dihapus (reset).<br>";
} else {
    echo "Error menghapus tabel 'Buku': " . mysqli_error($conn) . "<br>";
}

$createQuery = "CREATE TABLE Buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_buku VARCHAR(20) NOT NULL,
    nama_buku VARCHAR(100) NOT NULL,
    jenis_buku VARCHAR(50) NOT NULL,
    tahun_terbit VARCHAR(4) NOT NULL,
    kategori_buku VARCHAR(50) NOT NULL,
    gambar VARCHAR(100) NOT NULL
)";

if (mysqli_query($conn, $createQuery)) {
    echo "Tabel 'Buku' baru berhasil dibuat dengan struktur yang benar.<br>";
} else {
    echo "Error membuat tabel 'Buku': " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
