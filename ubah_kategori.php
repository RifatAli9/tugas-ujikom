<?php
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require 'function.php';

// ambil data di URL
$id = $_GET["id"];

// query data kategori berdasarkan id
$kt = query("SELECT * FROM kategori WHERE id_kategori = $id")[0];

// cek apakah tombol submit sudah ditekan atau belum
if( isset($_POST["submit"]) ) {
    
    // cek apakah data berhasil diubah atau tidak
    if( ubah_kategori($_POST) > 0 ) {
        echo "
            <script>
                setTimeout(function() {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Kategori berhasil diubah!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.location.href = 'kategori.php';
                        }
                    });
                }, 10);
            </script>
        ";
    } else {
        echo "
            <script>
                setTimeout(function() {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Kategori gagal diubah!',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.location.href = 'kategori.php';
                        }
                    });
                }, 10);
            </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <div class="container mt-5">
        <h1>Ubah Kategori</h1>

        <form action="" method="post">
            <input type="hidden" name="id" value="<?= $kt["id_kategori"]; ?>">
            
            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required value="<?= $kt["nama_kategori"]; ?>">
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Ubah Data!</button>
            <a href="kategori.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

</body>
</html>
