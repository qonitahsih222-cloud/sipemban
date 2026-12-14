<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik          = mysqli_real_escape_string($koneksi, $_POST['nik'] ?? '');
    $nama         = mysqli_real_escape_string($koneksi, $_POST['nama'] ?? '');
    $nama_lembaga = mysqli_real_escape_string($koneksi, $_POST['nama_lembaga'] ?? '');
    $alamat       = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');
	$email        = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
	$no_hp        = mysqli_real_escape_string($koneksi, $_POST['no_hp'] ?? '');

    // Cek ketersediaan NIK atau Nama di tbl_mustahik
    $cek_user = mysqli_query($koneksi, "SELECT * FROM tbl_mustahik WHERE nama='$nama' OR nik='$nik'");
    
    if ($cek_user && mysqli_num_rows($cek_user) > 0) {
        header("Location: form-register.php?pesan=username_ada");
        exit();
    }

    // Query INSERT disesuaikan dengan kolom tabel: tbl_mustahik (nama, nama_lembaga, alamat, nik)
    $query = "INSERT INTO tbl_mustahik (nama, nama_lembaga, alamat, nik, email, notelp) 
              VALUES ('$nama', '$nama_lembaga', '$alamat', '$nik', '$email', '$no_hp')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=berhasil_daftar");
        exit();
    } else {
        header("Location: register.php?pesan=gagal_save");
        exit();
    }
} else {
    header("Location: proses_register.php");
    exit();
}
?>