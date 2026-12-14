<?php
//include 'koneksi.php';

// Cek autentikasi user
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

	$email=$_SESSION['email'];
	$query  = "SELECT tbl_mustahik.*,tbl_mustahik.nama as nama_mustahik,tbl_user.* FROM  tbl_mustahik	
	JOIN tbl_user ON  tbl_user.email=tbl_mustahik.email
	WHERE tbl_mustahik.email='$email' ";
    
	// jalankan quer
	$result = mysqli_query($koneksi, $query);
	// ambil data hasil query
	$datauser=mysqli_fetch_array($result,MYSQLI_ASSOC);
	//print_r($datauser);
?>

        <!-- Banner Utama -->
        <div class="card card-custom bg-white p-4 mb-4 border-start border-success border-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h3 class="fw-bold text-success mb-1">Edit Profil User <?=$idUser;?></h3>
                    <p class="text-muted mb-0">Silahkan edit profil user anda !</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="dashboard.php" class="btn btn-success btn-lg rounded-pill px-4" >
                        <i class="fa fa-home me-1"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>


<div class="card card-custom bg-white p-4">
	<h5 class="fw-bold mb-3 text-dark">
		<i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>Profil User
	</h5>


    <form action="dashboard.php?page=update-profil" method="POST">

        <div class="form-group">
            <label for="email" class="form-label fw-bold">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?=$datauser['email'];?>" readonly style="background-color:#dedede">
			
	    </div>

        <div class="form-group">
            <label for="nik" class="form-label fw-bold">NIK</label>
            <input type="text" name="nik" id="nik" class="form-control" maxlength="16" required autocomplete="off" value="<?=$datauser['nik'];?>" autofocus>
        </div>
		
        <div class="form-group">
            <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="form-control" required value="<?=$datauser['nama_mustahik'];?>">
        </div>

	
        <div class="form-group">
            <label for="nama" class="form-label fw-bold">Nama Lembaga</label>
            <input type="text" name="nama_lembaga" id="nama_lembaga" class="form-control" required value="<?=$datauser['nama_lembaga'];?>">
        </div>

		
        <div class="form-group">
            <label for="password" class="form-label fw-bold">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Silahkan isi jika akan merubah password">
        </div>
        <div class="form-group">
            <label for="no_hp" class="form-label fw-bold">No. HP / WhatsApp</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?=$datauser['notelp'];?>" required>
        </div>
        <div class="form-group">
            <label for="alamat" class="form-label fw-bold" >Alamat Lengkap</label>
            <textarea name="alamat" id="alamat" rows="3" class="form-control" required><?=$datauser['alamat'];?></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Update Profil</button>
    </form>

</div>