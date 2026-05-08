<?php
require_once 'koneksi.php';
$error = "";

// Cek ID Buku
if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id = '$id'");
$buku = mysqli_fetch_assoc($query);

if(!$buku){
    header("Location: index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $judul_buku = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $nama_pengarang = mysqli_real_escape_string($conn, $_POST['nama_pengarang']);
    $tahun_terbit = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    
    // Cover lama sebagai default update
    $foto_sampul = $buku['foto_sampul'];

    // Handle jika user upload gambar baru
    if(isset($_FILES['foto_sampul']) && $_FILES['foto_sampul']['error'] === 0){
        $namaFile = $_FILES['foto_sampul']['name'];
        $ukuranFile = $_FILES['foto_sampul']['size'];
        $tmpName = $_FILES['foto_sampul']['tmp_name'];

        $ekstensiValid = ['jpg', 'jpeg', 'png'];
        $ekstensiFile = explode('.', $namaFile);
        $ekstensiFile = strtolower(end($ekstensiFile));

        if(!in_array($ekstensiFile, $ekstensiValid)){
            $error = "Yang Anda upload bukan gambar yang valid.";
        } else if($ukuranFile > 2000000){
            $error = "Ukuran gambar terlalu besar (Maksimal 2MB).";
        } else {
            // Hapus gambar lama jika ada dan bukan default
            if($buku['foto_sampul'] != 'default.png' && file_exists('upload/' . $buku['foto_sampul'])){
                unlink('upload/' . $buku['foto_sampul']);
            }

            $namaBaru = uniqid() . '.' . $ekstensiFile;
            move_uploaded_file($tmpName, 'upload/' . $namaBaru);
            $foto_sampul = $namaBaru;
        }
    }

    if(empty($error)){
        $query_update = "UPDATE buku SET 
                         judul_buku = '$judul_buku', 
                         nama_pengarang = '$nama_pengarang', 
                         tahun_terbit = '$tahun_terbit', 
                         foto_sampul = '$foto_sampul' 
                         WHERE id = '$id'";
        
        if(mysqli_query($conn, $query_update)){
            header("Location: index.php?pesan=edit");
            exit;
        } else {
            $error = "Gagal mengupdate data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpustakaan Mini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-open me-2"></i>Perpustakaan Mini
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 text-primary"><i class="fas fa-edit me-2"></i>Edit Data Buku</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger"><?= $error; ?></div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Buku</label>
                                <input type="text" name="judul_buku" class="form-control" required value="<?= $buku['judul_buku']; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Pengarang</label>
                                <input type="text" name="nama_pengarang" class="form-control" required value="<?= $buku['nama_pengarang']; ?>">
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tahun Terbit</label>
                                    <input type="number" name="tahun_terbit" class="form-control" min="1900" max="<?= date('Y') ?>" required value="<?= $buku['tahun_terbit']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Ganti Foto Sampul</label>
                                    <input type="file" name="foto_sampul" class="form-control" accept=".jpg, .jpeg, .png">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti cover.</small>
                                </div>
                            </div>
                            
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary btn-custom"><i class="fas fa-arrow-left"></i> Batal</a>
                                <button type="submit" class="btn btn-primary btn-custom"><i class="fas fa-save"></i> Update Buku</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>