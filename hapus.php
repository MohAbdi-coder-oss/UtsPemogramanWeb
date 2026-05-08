<?php
require_once 'koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // Ambil data buku untuk menghapus gambar sampul fisiknya
    $query_cek = mysqli_query($conn, "SELECT foto_sampul FROM buku WHERE id = '$id'");
    $buku = mysqli_fetch_assoc($query_cek);

    if($buku){
        // Hapus file gambar dari folder jika bukan gambar default
        if($buku['foto_sampul'] != 'default.png'){
            $path = "upload/" . $buku['foto_sampul'];
            if(file_exists($path)){
                unlink($path);
            }
        }

        // Hapus data dari database
        $query_hapus = "DELETE FROM buku WHERE id = '$id'";
        if(mysqli_query($conn, $query_hapus)){
            header("Location: index.php?pesan=hapus");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        header("Location: index.php");
    }
} else {
    header("Location: index.php");
}
?>