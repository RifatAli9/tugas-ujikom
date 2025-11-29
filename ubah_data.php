<?php
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require 'function.php';

// ambil data di URL
$id = $_GET["id"];

// query data buku berdasarkan id
$bk = query("SELECT * FROM Buku WHERE id = $id")[0];

// ambil data kategori
$kategori = query("SELECT * FROM kategori");


// cek apakah tombol submit sudah ditekan atau belum
if( isset($_POST["submit"]) ) {
    
    // cek apakah data berhasil diubah atau tidak
    if( ubah_data($_POST) > 0 ) {
        echo "
            <script>
                setTimeout(function() {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data berhasil diubah!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.location.href = 'UjiKopetensipromnet.php';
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
                        text: 'Data gagal diubah!',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.location.href = 'UjiKopetensipromnet.php';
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
    <title>Ubah Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <div class="container mt-5">
        <h1>Ubah Data Buku</h1>

        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $bk["id"]; ?>">
            <input type="hidden" name="gambarLama" value="<?= $bk["gambar"]; ?>">
            
            <div class="mb-3">
                <label for="id_buku" class="form-label">Id Buku</label>
                <input type="text" class="form-control" id="id_buku" name="id_buku" required value="<?= $bk["id_buku"]; ?>">
            </div>
            <div class="mb-3">
                <label for="nama_buku" class="form-label">Nama Buku</label>
                <input type="text" class="form-control" id="nama_buku" name="nama_buku" required value="<?= $bk["nama_buku"]; ?>">
            </div>
            <div class="mb-3">
                <label for="jenis_buku" class="form-label">Jenis Buku</label>
                <input type="text" class="form-control" id="jenis_buku" name="jenis_buku" required value="<?= $bk["jenis_buku"]; ?>">
            </div>
            <div class="mb-3">
                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                <input type="text" class="form-control" id="tahun_terbit" name="tahun_terbit" required value="<?= $bk["tahun_terbit"]; ?>">
            </div>
            <div class="mb-3">
                <label for="kategori_buku" class="form-label">Kategori</label>
                <select class="form-select" id="kategori_buku" name="kategori_buku" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach($kategori as $kat) : ?>
                        <?php if( $kat['nama_kategori'] == $bk['kategori_buku'] ) : ?>
                            <option value="<?= $kat['nama_kategori']; ?>" selected><?= $kat['nama_kategori']; ?></option>
                        <?php else : ?>
                            <option value="<?= $kat['nama_kategori']; ?>"><?= $kat['nama_kategori']; ?></option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label> <br>
                <img src="img/<?= $bk['gambar']; ?>" width="40"> <br>
                <input type="file" class="form-control" id="gambar" name="gambar">
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Ubah Data!</button>
            <a href="UjiKopetensipromnet.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

</body>
</html>
