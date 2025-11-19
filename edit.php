<?php
include 'koneksi.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<h2>Edit Data Siswa</h2>

<form action="" method="POST">
    <label>Nama :</label><br>
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>

    <label>Kelas :</label><br>
    <input type="text" name="kelas" value="<?php echo $row['kelas']; ?>"><br><br>

    <label>Jurusan :</label><br>
    <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    $update = $pdo->prepare("UPDATE siswa SET nama=?, kelas=?, jurusan=? WHERE id=?");
    $update->execute([$nama, $kelas, $jurusan, $id]);

    echo "<script>alert('Data berhasil diupdate'); window.location='tampil.php';</script>";
}
?>

