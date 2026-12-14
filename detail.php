<?php
// Cek apakah user sudah login. Jika belum, kembalikan ke halaman login (index.php)
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}


// query detail
// satu  pengajuan 
	$idUser=$_SESSION['id_user'];
	$idPengajuan =$_GET['id'];
	$query  = "SELECT tbl_pengajuan.*,tbl_user.nama,tbl_user.email,tbl_mustahik.notelp FROM tbl_pengajuan
				JOIN tbl_user ON tbl_user.id_user=tbl_pengajuan.id_user
				JOIN tbl_mustahik ON tbl_mustahik.email=tbl_user.email
				WHERE tbl_pengajuan.id_pengajuan=$idPengajuan";
	$result = mysqli_query($koneksi, $query);
	$baris=mysqli_fetch_array($result,MYSQLI_ASSOC);

?>

        <!-- Banner Utama -->
        <div class="card card-custom bg-white p-4 mb-4 border-start border-success border-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h3 class="fw-bold text-success mb-1">Detail Pengajuan Bantuan</h3>
                    <p class="text-muted mb-0">Berikut detail pengajuan atas nama <?= htmlspecialchars($baris['nama'] ?? '-') ?></p>
                </div>
                <div class="mt-3 mt-md-0">
                    <button type="button" onclick="history.back()" class="btn btn-success btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalPengajuan">
                        <i class="fa fa-home me-1"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
		
		
		
		
		        <!-- Tabel Riwayat Status Pengajuan -->
        <div class="card card-custom bg-white p-4">
            <h5 class="fw-bold mb-3 text-dark">
				<i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>Detail Pengajuan
			</h5>
			
			
			<div class="row mb-2">
				<div class="col-md-4 fw-bold">Nama Mustahiq  </div>
				<div class="col-md-8"><?=$baris['nama'];?>  </div>			
			</div>
			
			
			
			<div class="row mb-2">
				<div class="col-md-4 fw-bold">Nomor Telepon  </div>
				<div class="col-md-8"><?=$baris['notelp'];?>  </div>			
			</div>
			
			
			<div class="row mb-2">
				<div class="col-md-4 fw-bold">Alamt Email  </div>
				<div class="col-md-8"><?=$baris['email'];?>  </div>			
			</div>


			<div class="row mb-2">
				<div class="col-md-4 fw-bold">Tanggal  </div>
				<div class="col-md-8"><?=$baris['tanggal'];?>  </div>			
			</div>


			
			<div class="row mb-2">
				<div class="col-md-4 fw-bold">Nominal Ajuan  </div>
				<div class="col-md-8">Rp <?=number_format($baris['nominal_permohonan'],0,',','.');?>  </div>			
			</div>
			
			<div class="row mb-2">
				<div class="col-md-4 fw-bold">Jenis Bantuan  </div>
				<div class="col-md-8"><?=$baris['kategori_bantuan'];?>  </div>			
			</div>



            <h5 class="fw-bold mt-4 text-dark">
				<i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>Berkas Pengajuan
			</h5>
			
			<div class="row">
				<div class="col-md-6">
					<img src="../uploads/<?=$baris['berkas_pendukung'];?>" class="img-thumbnail">
				</div>

				<div class="col-md-6">
					<img src="../uploads/<?=$baris['berkas_sktm'];?>" class="img-thumbnail">				
				</div>
			
			</div>

		</div>	


