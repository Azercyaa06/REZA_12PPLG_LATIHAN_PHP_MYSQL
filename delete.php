<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM mahasiswa WHERE id='$id'";
$result = mysqli_query($koneksi, $query);

if ($result) {
    echo "<script>alert('Data berhasil dihapus'); window.location='tampil.php';</script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
