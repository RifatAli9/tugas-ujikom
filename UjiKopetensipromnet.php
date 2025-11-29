<?php
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

// koneksi fungsi
require("function.php");

// koneksi ke database
$conn = new mysqli("localhost", "root", "", "toko_buku");

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ambil semua data buku (contoh)
$query = query("SELECT * FROM buku");
$Buku = $query;

// ambil data kategori untuk dropdown
$kategori = query("SELECT * FROM kategori");

// tombol cari ditekan
if( isset($_POST["tombol_search"]) ) {
    $Buku = cari($_POST["keyword"]);
}

// cek apakah tombol submit sudah ditekan atau belum
if( isset($_POST["submit_tambah"]) ) {
    
    // cek apakah data berhasil ditambahkan atau tidak
    if( tambah_data($_POST) > 0 ) {
        echo "
            <script>
                alert('data berhasil ditambahkan!');
                document.location.href = 'UjiKopetensipromnet.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('data gagal ditambahkan!');
                document.location.href = 'UjiKopetensipromnet.php';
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
    <title>Materi PHP MySQL</title>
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
        
        <!-- Navigasi dihapus, jadi kosong -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white fw-bold" href="UjiKopetensipromnet.php">Data Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="kategori.php">Data Kategori</a>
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


            <h1>Data Buku</h1>


            <div class="d-flex justify-content-between align-items-center">
                <button class="mb-2 btn-sm btn-primary" onclick="showTambahModal()">Tambah Data</button>


                <form class="mb-2" action="" method="POST">
                    <div class="input-group">
                        <input type="text" class="form-control" name="keyword" placeholder="Cari produk..." autocomplete="off">
                        <button class="btn btn-primary" type="submit" name="tombol_search">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
           
            <table class="table table-striped table-hover">
                <tr>
                    <th>No.</th>
                    <th>Id.buku</th>
                    <th>Nama Buku</th>
                    <th>Jenis Buku</th>
                    <th>Tahun Terbit</th>
                    <th>Gambar</th>
                    <th>Kategori</th>
                </tr>
                <?php $no=1 ?>
                <?php foreach($Buku as $data): ?>
                <tr>
                    <td> <?= $no ?> </td>
                    <td> <?= $data['id_buku'] ?> </td>
                    <td> <?= $data['nama_buku'] ?> </td>
                    <td> <?= $data['jenis_buku'] ?> </td>
                    <td> <?= $data['tahun_terbit'] ?> </td>
                    <td>
                        <img src="img/<?= $data['gambar'] ?>" height="70" width="70" alt="">
                    </td>
                    <td> <?= $data['kategori_buku'] ?> </td>
                    <td>
                        <a href="ubah_data.php?id=<?= $data['id'] ?>">
                            <button class="btn-sm btn-success">Edit</button>
                        </a>

                        <button class="btn-sm btn-danger" onclick="confirmDelete(<?= $data['id'] ?>)">Hapus</button>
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
        // Ambil data kategori dari PHP
        const categories = <?php echo json_encode($kategori); ?>;
        
        let options = '<option value="">Pilih Kategori</option>';
        categories.forEach(cat => {
            options += `<option value="${cat.nama_kategori}">${cat.nama_kategori}</option>`;
        });

        Swal.fire({
            title: 'Tambah Data Buku',
            html: `
                <form id="tambahForm" action="" method="post" enctype="multipart/form-data">
                    <div class="mb-3 text-start">
                        <label for="id_buku" class="form-label">Id Buku</label>
                        <input type="text" class="form-control" id="id_buku" name="id_buku" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label for="nama_buku" class="form-label">Nama Buku</label>
                        <input type="text" class="form-control" id="nama_buku" name="nama_buku" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label for="jenis_buku" class="form-label">Jenis Buku</label>
                        <input type="text" class="form-control" id="jenis_buku" name="jenis_buku" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="text" class="form-control" id="tahun_terbit" name="tahun_terbit" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label for="kategori_buku" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori_buku" name="kategori_buku" required>
                            ${options}
                        </select>
                    </div>
                    <div class="mb-3 text-start">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" required>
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
                    return false; // Prevent closing if invalid
                }
                form.submit();
            }
        });
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hapus_data.php?id=' + id;
            }
        })
    }
</script>
</body>
</html>
