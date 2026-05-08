<?php
// Memanggil file koneksi
require_once 'koneksi.php';

// Menghitung Statistik Dashboard
$q_total_buku = mysqli_query($conn, "SELECT COUNT(id) as total FROM buku");
$total_buku = mysqli_fetch_assoc($q_total_buku)['total'];

$q_total_pengarang = mysqli_query($conn, "SELECT COUNT(DISTINCT nama_pengarang) as total FROM buku");
$total_pengarang = mysqli_fetch_assoc($q_total_pengarang)['total'];

// Query untuk mencari buku terbaru (berdasarkan id atau tanggal dibuat)
$q_buku_terbaru = mysqli_query($conn, "SELECT judul_buku FROM buku ORDER BY id DESC LIMIT 1");
$buku_terbaru = mysqli_fetch_assoc($q_buku_terbaru);
$judul_terbaru = $buku_terbaru ? $buku_terbaru['judul_buku'] : "Belum ada data";

// Menangani Pencarian (Search)
$where = "";
if(isset($_GET['search']) && $_GET['search'] != '') {
    $keyword = mysqli_real_escape_string($conn, $_GET['search']);
    $where = " WHERE judul_buku LIKE '%$keyword%' OR nama_pengarang LIKE '%$keyword%' ";
}

// Query mengambil data buku
$query = "SELECT * FROM buku $where ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Mini Sekolah</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Modern Minimalist (Internal CSS untuk menghindari masalah cache) -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            background-color: #fdfdfd;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1f2937;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar Override (Efek Glassmorphism & Putih Bersih) */
        .navbar.bg-primary {
            background-color: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #f3f4f6;
            box-shadow: none !important;
            padding: 1rem 0;
        }

        .navbar-dark .navbar-brand {
            color: #111827 !important;
            font-weight: 700;
            letter-spacing: -0.5px;
            font-size: 1.25rem;
        }

        .navbar-dark .navbar-brand i {
            color: #111827;
        }

        /* Card Statistik - Clean White Look */
        .card-stat {
            background-color: #ffffff !important;
            border: 1px solid #f3f4f6;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            color: #111827 !important;
        }

        .card-stat .card-title {
            color: #6b7280;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-stat h2 {
            color: #111827;
            font-weight: 800;
            font-size: 2.2rem;
            letter-spacing: -1px;
        }

        /* Kustomisasi Icon Statistik Berdasarkan Class Background Bawaan */
        .card-stat.bg-primary .icon-stat { color: #4f46e5; background: #e0e7ff; padding: 12px; border-radius: 14px; font-size: 1.5rem; opacity: 1; }
        .card-stat.bg-success .icon-stat { color: #10b981; background: #d1fae5; padding: 12px; border-radius: 14px; font-size: 1.5rem; opacity: 1; }
        .card-stat.bg-info .icon-stat { color: #0ea5e9; background: #e0f2fe; padding: 12px; border-radius: 14px; font-size: 1.5rem; opacity: 1; }

        /* Card Buku */
        .book-card {
            border: 1px solid #f3f4f6;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            background: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
            transform: translateY(-5px);
            border-color: #e5e7eb;
        }

        .book-cover-container {
            height: 260px;
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .book-cover {
            width: auto;
            max-width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.4s ease;
        }

        .book-card:hover .book-cover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .card-body-flex {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            padding: 1.5rem;
        }

        .book-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.4rem;
            line-height: 1.4;
            letter-spacing: -0.01em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            color: #6b7280;
            font-size: 0.85rem;
            margin-bottom: 0.75rem;
            font-weight: 500;
        }

        .book-year {
            display: inline-block;
            background-color: #f3f4f6;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #374151;
        }

        .card-actions {
            margin-top: auto;
            padding-top: 1.25rem;
            border-top: 1px dashed #e5e7eb;
        }

        /* Tombol dan Input (Utils) */
        .btn-custom {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            letter-spacing: -0.01em;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: #111827 !important;
            border-color: #111827 !important;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #374151 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.2);
        }

        .btn-outline-primary {
            color: #374151;
            border-color: #e5e7eb;
            background-color: #ffffff;
        }

        .btn-outline-primary:hover {
            background-color: #f3f4f6;
            color: #111827;
            border-color: #d1d5db;
        }

        .btn-outline-danger {
            color: #ef4444;
            border-color: #fee2e2;
            background-color: #fef2f2;
        }

        .btn-outline-danger:hover {
            background-color: #fee2e2;
            color: #dc2626;
            border-color: #fecaca;
        }

        /* Kotak Pencarian Modern */
        .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02) !important;
            transition: border-color 0.2s;
        }

        .input-group:focus-within {
            border-color: #111827;
        }

        .input-group .form-control {
            border: none;
            background: #ffffff;
            padding: 12px 20px;
            font-size: 0.95rem;
        }

        .input-group .form-control:focus {
            box-shadow: none;
        }

        .input-group .btn-primary {
            border-radius: 0;
            padding: 0 24px;
        }

        /* Custom Alert Minimalis */
        .alert {
            border-radius: 16px;
            border: none;
            font-weight: 500;
        }
        .alert-success { background-color: #ecfdf5; color: #065f46; }
        .alert-info { background-color: #eff6ff; color: #1e40af; }
        .alert-warning { background-color: #fef3c7; color: #92400e; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-book-open me-2"></i>Perpustakaan
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        
        <!-- Dashboard Statistik -->
        <div class="row mb-5 g-4">
            <div class="col-md-4">
                <div class="card card-stat bg-primary h-100">
                    <div class="card-body d-flex justify-content-between align-items-center p-4">
                        <div>
                            <h6 class="card-title mb-0">Total Buku</h6>
                            <h2 class="mt-2 mb-0 fw-bold"><?= $total_buku; ?></h2>
                        </div>
                        <i class="fas fa-book icon-stat"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat bg-success h-100">
                    <div class="card-body d-flex justify-content-between align-items-center p-4">
                        <div>
                            <h6 class="card-title mb-0">Total Pengarang</h6>
                            <h2 class="mt-2 mb-0 fw-bold"><?= $total_pengarang; ?></h2>
                        </div>
                        <i class="fas fa-user-edit icon-stat"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat bg-info h-100">
                    <div class="card-body d-flex justify-content-between align-items-center p-4">
                        <div>
                            <h6 class="card-title mb-0">Buku Terbaru</h6>
                            <p class="mt-2 mb-0 fw-bold small text-truncate" style="max-width: 150px; font-size: 1.1rem;" title="<?= $judul_terbaru; ?>"><?= $judul_terbaru; ?></p>
                        </div>
                        <i class="fas fa-star icon-stat"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Toolbar: Pencarian & Tombol Tambah -->
        <div class="row mb-4 align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <a href="tambah.php" class="btn btn-primary btn-custom shadow-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Buku Baru
                </a>
            </div>
            <div class="col-md-6">
                <form action="index.php" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari judul atau nama pengarang..." value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if(isset($_GET['pesan'])): ?>
            <?php if($_GET['pesan'] == 'tambah'): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Buku berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif($_GET['pesan'] == 'edit'): ?>
                <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-info-circle me-2"></i>Data buku berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif($_GET['pesan'] == 'hapus'): ?>
                <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>Data buku berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Daftar Buku (Grid Cards) -->
        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card book-card">
                            <div class="book-cover-container">
                                <?php 
                                    // Tampilkan gambar jika ada di folder upload, jika tidak gunakan placeholder
                                    $cover_path = "upload/" . $row['foto_sampul'];
                                    if($row['foto_sampul'] != '' && file_exists($cover_path) && $row['foto_sampul'] != 'default.png') {
                                        $img_src = $cover_path;
                                    } else {
                                        // Fallback ke placeholder warna abu-abu bersih
                                        $img_src = "https://via.placeholder.com/300x400.png?text=Buku&bg=e2e8f0&text=64748b";
                                    }
                                ?>
                                <img src="<?= $img_src; ?>" alt="Sampul Buku" class="book-cover">
                            </div>
                            <div class="card-body card-body-flex">
                                <h5 class="book-title" title="<?= $row['judul_buku']; ?>"><?= $row['judul_buku']; ?></h5>
                                <p class="book-author"><?= $row['nama_pengarang']; ?></p>
                                <div class="mb-3">
                                    <span class="book-year"><?= $row['tahun_terbit']; ?></span>
                                </div>
                                
                                <div class="card-actions d-flex justify-content-between gap-2">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary flex-fill">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger flex-fill" onclick="return confirm('Yakin ingin menghapus buku ini?');">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-light text-center p-5 rounded-4 shadow-sm" style="border: 1px dashed #cbd5e1;">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-50"></i>
                        <h5 class="text-secondary fw-bold">Belum ada data buku</h5>
                        <p class="text-muted mb-0">Silakan tambahkan data buku baru atau gunakan kata kunci pencarian yang lain.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>