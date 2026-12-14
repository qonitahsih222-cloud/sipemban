<?php
	// Cek apakah user sudah login. Jika belum, kembalikan ke halaman login (index.php)
	if (!isset($_SESSION['id_user'])) {
		header("Location: index.php");
		exit;
	}

    $nik          = mysqli_real_escape_string($koneksi, $_POST['nik'] ?? '');
    $nama         = mysqli_real_escape_string($koneksi, $_POST['nama'] ?? '');
    $nama_lembaga = mysqli_real_escape_string($koneksi, $_POST['nama_lembaga'] ?? '');
    $alamat       = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');
	$email        = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
	$no_hp     		= mysqli_real_escape_string($koneksi, $_POST['no_hp'] ?? '');

    // Query UPDATE disesuaikan dengan kolom tabel: tbl_mustahik
	$query = "UPDATE tbl_mustahik SET 
            nama = '$nama', 
            nama_lembaga = '$nama_lembaga', 
            alamat = '$alamat', 
            nik = '$nik', 
			notelp ='$no_hp'
			WHERE email  = '$email'
		  ";
		  
		  $eksekusi = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));



	$password     		= mysqli_real_escape_string($koneksi, $_POST['password'] ?? '');
	// jika password tidak kosong
	if($password!=null){
	// Query UPDATE password
	$query = "UPDATE tbl_user SET 
            password = md5('$password')
			WHERE email  = '$email'";		
		   $eksekusiGantiPassword = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));
	}

        header("Location: dashboard.php?page=edit-profil");
?>
		