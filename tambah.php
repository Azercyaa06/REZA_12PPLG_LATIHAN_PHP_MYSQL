<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
 <title>Tambah Data Siswa</title>
</head>
<body>
 <h2>Form Tambah Data Siswa</h2>
 <form method="POST">
 <label>Nama:</label><br>
 <input type="text" name="nama" required><br><br>
 <label>Kelas:</label><br>
 <input type="text" name="kelas" required><br><br>
 <label>Jurusan:</label><br>
 <input type="text" name="jurusan" required><br><br>
 <button type="submit" name="simpan">Simpan</button>
 </form>
 <?php
 if (isset($_POST['simpan'])) {
 $nama = $_POST['nama'];
 $kelas = $_POST['kelas'];
 $jurusan = $_POST['jurusan'];
 $query = $pdo->prepare("INSERT INTO siswa (nama, kelas,
jurusan) VALUES (?, ?, ?)");
 $query->execute([$nama, $kelas, $jurusan]);
 echo "<p>Data berhasil disimpan!</p>";
 }
 ?>
</body>
</html>