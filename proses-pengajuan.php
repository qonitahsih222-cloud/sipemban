<?php
session_start();
include 'koneksi.php';

// Cek autentikasi user
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user            = $_SESSION['id_user'];
    $kategori_bantuan   = mysqli_real_escape_string($koneksi, $_POST['kategori_bantuan']);
    $nominal_permohonan = mysqli_real_escape_string($koneksi, $_POST['nominal_permohonan']);
    $alasan_pengajuan   = mysqli_real_escape_string($koneksi, $_POST['alasan_pengajuan']);
    $tanggal            = date('Y-m-d');
    $status             = 'Verifikasi Berkas';

    // Folder tujuan upload berkas
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Process Upload SKTM (Wajib)
    $berkas_sktm_name = time() . '_sktm_' . basename($_FILES['berkas_sktm']['name']);
    $target_sktm      = $target_dir . $berkas_sktm_name;
    move_uploaded_file($_FILES['berkas_sktm']['tmp_name'], $target_sktm);

    // Process Upload Berkas Pendukung (Opsional)
    $berkas_pendukung_name = '';
    if (!empty($_FILES['berkas_pendukung']['name'])) {
        $berkas_pendukung_name = time() . '_pendukung_' . basename($_FILES['berkas_pendukung']['name']);
        $target_pendukung      = $target_dir . $berkas_pendukung_name;
        move_uploaded_file($_FILES['berkas_pendukung']['tmp_name'], $target_pendukung);
    }

    // Simpan data pengajuan ke tabel database
    $query = "INSERT INTO tbl_pengajuan (id_user, kategori_bantuan, nominal_permohonan, alasan_pengajuan, berkas_sktm, berkas_pendukung, tanggal, status) 
              VALUES ('$id_user', '$kategori_bantuan', '$nominal_permohonan', '$alasan_pengajuan', '$berkas_sktm_name', '$berkas_pendukung_name', '$tanggal', '$status')";

    if (mysqli_query($koneksi, $query)) {
        // Berhasil disimpan, kembali ke dashboard
        header("Location: dashboard.php?status=sukses");
        exit;
    } else {
        // Gagal menyimpan
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>