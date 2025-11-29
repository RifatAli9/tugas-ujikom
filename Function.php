<?php
$conn = mysqli_connect("localhost", "root", "", "toko_buku");


// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;


    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}


// fungsi upload gambar
function upload() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // cek jika ukurannya terlalu besar
    if( $ukuranFile > 1000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    // Pastikan folder img ada
    if (!file_exists('img')) {
        mkdir('img', 0777, true);
    }

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

// fungsi untuk menambahkan data ke database
function tambah_data($data){
    global $conn;

    $nim = htmlspecialchars($data['id_buku']);
    $nama = htmlspecialchars($data['nama_buku']);
    $email = htmlspecialchars($data['jenis_buku']);
    $tahun = htmlspecialchars($data['tahun_terbit']);
    $jurusan = htmlspecialchars($data['kategori_buku']);

    // upload gambar
    $gambar = upload();
    if( !$gambar ) {
        return false;
    }

    $query = "INSERT INTO Buku (id_buku, nama_buku, jenis_buku, tahun_terbit, kategori_buku, gambar)
                  VALUES ('$nim', '$nama', '$email', '$tahun', '$jurusan', '$gambar')
                 ";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}




// fungsi untuk menghapus data dari database
function hapus_data($id){
    global $conn;


    $query = "DELETE FROM Buku WHERE id = $id";


    $result = mysqli_query($conn, $query);


    return mysqli_affected_rows($conn);    
}




// fungsi untuk mengubah data dari database
function ubah_data($data){
    global $conn;

    $id = $data['id'];
    $nim = htmlspecialchars($data['id_buku']);
    $nama = htmlspecialchars($data['nama_buku']);
    $email = htmlspecialchars($data['jenis_buku']);
    $tahun = htmlspecialchars($data['tahun_terbit']);
    $jurusan = htmlspecialchars($data['kategori_buku']);
    $gambarLama = htmlspecialchars($data['gambarLama']);

    // cek apakah user pilih gambar baru atau tidak
    if( $_FILES['gambar']['error'] === 4 ) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
    }

    $query = "UPDATE Buku SET
                id_buku = '$nim',
                nama_buku = '$nama',
                jenis_buku = '$email',
                tahun_terbit = '$tahun',
                kategori_buku = '$jurusan',
                gambar = '$gambar'
              WHERE id = $id
             ";

     mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn);
}





// fungsi registrasi
function register($data){
    global $conn;

    $username = strtolower(stripslashes($data["username"]));
    $email = htmlspecialchars($data["email"]);
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $confirm_password = mysqli_real_escape_string($conn, $data["confirm_password"]);

    // cek username sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    if(mysqli_fetch_assoc($result)){
        return "Username sudah terdaftar!";
    }

    // cek konfirmasi password
    if($password !== $confirm_password){
        return "Konfirmasi password tidak sesuai!";
    }

    // cek panjang password
    if(strlen($password) < 8){
        return "Password kurang dari 8 huruf!";
    }

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO user VALUES('', '$username', '$email', '$password')");

    if(mysqli_affected_rows($conn) > 0) {
        return mysqli_affected_rows($conn);
    } else {
        return mysqli_error($conn);
    }
}

// fungsi login
function login($data){
    global $conn;

    $username = $data["username"];
    $password = $data["password"];

    $result = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");

    // cek username
    if(mysqli_num_rows($result) === 1){
        // cek password
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row["password"])){
            // set session
            $_SESSION["login"] = true;
            return 1;
        }
    }

    return "Username atau password salah!";
}

function cari($keyword) {
    $query = "SELECT * FROM Buku
                WHERE
              nama_buku LIKE '%$keyword%' OR
              jenis_buku LIKE '%$keyword%' OR
              tahun_terbit LIKE '%$keyword%' OR
              kategori_buku LIKE '%$keyword%' OR
              id_buku LIKE '%$keyword%'
            ";
    return query($query);
}

// --- FUNGSI KATEGORI ---

function tambah_kategori($data) {
    global $conn;
    $nama = htmlspecialchars($data['nama_kategori']);
    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapus_kategori($id) {
    global $conn;
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id");
    return mysqli_affected_rows($conn);
}

function ubah_kategori($data) {
    global $conn;
    $id = $data['id'];
    $nama = htmlspecialchars($data['nama_kategori']);
    $query = "UPDATE kategori SET nama_kategori = '$nama' WHERE id_kategori = $id";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function cari_kategori($keyword) {
    $query = "SELECT * FROM kategori WHERE nama_kategori LIKE '%$keyword%'";
    return query($query);
}
?>
