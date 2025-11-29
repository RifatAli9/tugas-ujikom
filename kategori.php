<?php
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require 'function.php';

// ambil data kategori
$kategori = query("SELECT * FROM kategori");

// tombol cari ditekan
if( isset($_POST["tombol_search"]) ) {
    $kategori = cari_kategori($_POST["keyword"]);
}

// cek apakah tombol submit tambah sudah ditekan
if( isset($_POST["submit_tambah"]) ) {
    if( tambah_kategori($_POST) > 0 ) {
        echo "
            <script>
                alert('Kategori berhasil ditambahkan!');
                document.location.href = 'kategori.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Kategori gagal ditambahkan!');
                document.location.href = 'kategori.php';
            </script>
        ";
    }
}

// cek apakah tombol hapus ditekan (via GET)
if( isset($_GET["hapus"]) ) {
    $id = $_GET["hapus"];
    if( hapus_kategori($id) > 0 ) {
        echo "
            <script>
                alert('Kategori berhasil dihapus!');
                document.location.href = 'kategori.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Kategori gagal dihapus!');
                document.location.href = 'kategori.php';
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
    <title>Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <!-- NAVBAR SECTION START  -->
    <nav class="navbar navbar-expand-lg navbar-light white bg-danger">
        <div class="container">
            <a class="navbar-brand text-white" href="#">Toko Buku</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="UjiKopetensipromnet.php">Data Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold" href="kategori.php">Data Kategori</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="logout.php" class="btn btn-light text-danger fw-bold">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <!-- NAVBAR SECTION END  -->
   
    <!-- CONTENT SECTION START -->
    <section class="p-3">
        <div class="container">

            <h1>Data Kategori</h1>

            <div class="d-flex justify-content-between align-items-center">
                <button class="mb-2 btn-sm btn-primary" onclick="showTambahModal()">Tambah Kategori</button>

                <form class="mb-2" action="" method="POST">
                    <div class="input-group">
                        <input type="text" class="form-control" name="keyword" placeholder="Cari kategori..." autocomplete="off">
                        <button class="btn btn-primary" type="submit" name="tombol_search">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
           
            <table class="table table-striped table-hover">
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
                <?php $no=1 ?>
                <?php foreach($kategori as $row): ?>
                <tr>
                    <td> <?= $no ?> </td>
                    <td> <?= $row['nama_kategori'] ?> </td>
                    <td>
                        <a href="ubah_kategori.php?id=<?= $row['id_kategori'] ?>">
                            <button class="btn-sm btn-success">Edit</button>
                        </a>

                        <button class="btn-sm btn-danger" onclick="confirmDelete(<?= $row['id_kategori'] ?>)">Hapus</button>
                    </td>
                </tr>
                <?php $no++; ?>
                <?php endforeach; ?>
            </table>

        </div>
    </section>
    <!-- CONTENT SECTION END -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<script>
    function showTambahModal() {
        Swal.fire({
            title: 'Tambah Kategori',
            html: `
                <form id="tambahForm" action="" method="post">
                    <div class="mb-3 text-start">
                        <label for="nama_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required>
                    </div>
                    <input type="hidden" name="submit_tambah" value="true">
                </form>
            `,
            showCancelButton: true,
            confirmButtonText: 'Tambah',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const form = document.getElementById('tambahForm');
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return false;
                }
                form.submit();
            }
        });
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Kategori yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'kategori.php?hapus=' + id;
            }
        })
    }
</script>
</body>
</html>
