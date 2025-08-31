<?php

// Konfigurasi koneksi 
$host = "localhost"; //ganti jika use MySQL berbeda
$user = "root"; //ganti jika ada password
$pass = "";
$db = "akademik_db";

//koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

//cek koneksi
if ($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}

//query ambil suatu data
$sql = "SELECT nim, nama, umur FROM mahasiswa ORDER BY nim ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpading="5" cellspacing="0">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Umur</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['nim']; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['umur']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>

</body>
</html>
<?php
$conn->close();
?>
