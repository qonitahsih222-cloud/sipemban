<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = $_POST['username'] ;
    $password    = $_POST['password'] ;

	$query  = "SELECT * FROM tbl_user WHERE  email='$login_input' AND  password=md5('$password') ";
    
	$result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // Pengecekan tanpa hash (pembandingan langsung)
      if (md5($password) === $row['password']) {
            $_SESSION['id_user'] = $row['id_user'];
           $_SESSION['nama']    = $row['nama'];
            $_SESSION['email']   = $row['email'];
            $_SESSION['notelp']  = $row['notelp'];
            $_SESSION['role']    = $row['role'];

			if($row['role']=='amilin'){
				header("Location: amilin2/dashboard.php");
				exit();
			} else {
				header("Location: dashboard.php");
				exit();				
			}
        }
    } else {
		header("Location: index.php?pesan=gagal");
	   exit();
	}
}
?>