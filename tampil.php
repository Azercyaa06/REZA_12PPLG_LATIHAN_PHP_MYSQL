<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #ddd;
        }
        a {
            margin-right: 8px;
        }
    </style>
</head>
<body>

<h2>Daftar Siswa</h2>

<a href="tambah.php">➕ Tambah Data</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $stmt = $pdo->query("SELECT * FROM siswa ORDER BY id DESC");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "
        <tr>
            <td>{$no}</td>
            <td>{$row['nama']}</td>
            <td>{$row['kelas']}</td>
            <td>{$row['jurusan']}</td>
            <td>
                <a href='edit.php?id={$row['id']}'>Edit</a>
                <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Yakin hapus?');\">Delete</a>
            </td>
        </tr>
        ";
        $no++;
    }
    ?>
</table>

</body>
</html>
