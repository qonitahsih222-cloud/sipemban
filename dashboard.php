<?php
session_start();
include '../koneksi.php';

// Cek apakah user sudah login. Jika belum, kembalikan ke halaman login (index.php)
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

// Ambil data user dari session
$nama_user  = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Mustahiq';
$id_user    = $_SESSION['id_user'] ?? '';

// ambil pengajuan 
	$idUser=$_SESSION['id_user'];
	$query  = "SELECT * FROM tbl_pengajuan";
	$result = mysqli_query($koneksi, $query);


?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Bantuan</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar-baznas {
            background-color: #006837; /* Hijau Khas BAZNAS */
        }
        .step-icon {
            font-size: 2.2rem;
            color: #006837;
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <!-- Header Navbar dengan Link Logout -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-baznas shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fa-solid fa-hand-holding-heart me-2"></i>Dashboard Amilin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3 text-white my-1">
                        <i class="fa-solid fa-circle-user me-1"></i> Selamat Datang, <strong><?= htmlspecialchars($nama_user); ?></strong>
                    </li>
                    <!-- Link / Tombol Logout -->
                    <li class="nav-item">
                        <a href="../logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="return confirm('Apakah Anda yakin ingin keluar?');">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container my-4">
	<?php
	if(isset($_GET['page'])){
	  include($_GET['page'].'.php');	
	} else {
	?>


        <!-- Banner Utama -->
        <div class="card card-custom bg-white p-4 mb-4 border-start border-success border-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h3 class="fw-bold text-success mb-1">Pengajuan Bantuan</h3>
                    <p class="text-muted mb-0">Ajukan permohonan bantuan Zakat, Infak, dan Sedekah ke Kantor BAZNAS Kab.Kuningan secara terintegrasi.</p>
                </div>

            </div>
        </div>

        <!-- Alur Pengajuan Bantuan Kantor BAZNAS -->
        <div class="row mb-4">
            <div class="col-12">
                <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-route me-2 text-success"></i>Alur Pengajuan Bantuan BAZNAS</h5>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card card-custom text-center p-3 h-100">
                    <div class="mb-2"><i class="fa-solid fa-file-signature step-icon"></i></div>
                    <h6 class="fw-bold">1. Permohonan Online</h6>
                    <small class="text-muted">Isi formulir dan unggah persyaratan (KTP, KK, SKTM, proposal/nota pendukung).</small>
					
					<div>
						<a href="dashboard.php?page=Daftar-Permohonan" class="mt-2 btn btn-success btn-sm">Daftar Permohonan</a>
					</div>
					
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card card-custom text-center p-3 h-100">
                    <div class="mb-2"><i class="fa-solid fa-file-circle-check step-icon"></i></div>
                    <h6 class="fw-bold">2. Verifikasi Berkas</h6>
                    <small class="text-muted">Petugas BAZNAS melakukan verifikasi kelengkapan & keabsahan berkas permohonan.</small>
					
					<div>
						<a href="dashboard.php?page=Verifikasi-Berkas" class="mt-2 btn btn-success btn-sm">Verifikasi Berkas</a>
					</div>
					
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card card-custom text-center p-3 h-100">
                    <div class="mb-2"><i class="fa-solid fa-user-check step-icon"></i></div>
                    <h6 class="fw-bold">3. Survei & Assessment</h6>
                    <small class="text-muted">Tim lapangan BAZNAS melakukan kunjungan/survei kelayakan asnaf mustahiq.</small>
					
					<div>
						<a href="dashboard.php?page=Survei-Disetujui" class="mt-2 btn btn-success btn-sm">Survei Disetujui</a>
					</div>
					
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card card-custom text-center p-3 h-100">
                    <div class="mb-2"><i class="fa-solid fa-hand-holding-dollar step-icon"></i></div>
                    <h6 class="fw-bold">4. Keputusan & Penyaluran</h6>
                    <small class="text-muted">Pencairan dana/penyerahan bantuan jika permohonan disetujui Pimpinan BAZNAS.</small>
					
					<div>
						<a href="dashboard.php?page=riwayat-penyaluran" class="mt-2 btn btn-success btn-sm">Riwayat Penyaluran</a>
					</div>
                </div>
            </div>
        </div>


        <!-- Alur Pengajuan Bantuan Kantor BAZNAS -->
        <div class="row mb-4">
            <div class="col-12">
                <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-route me-2 text-success"></i>Info Grafis</h5>
            </div>
			
			<?php
			include('infografis.php');
			?>
		</div>	

	<?php
	}
	?>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>