<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "akademik_db";

$conn = new mysqli($host, $username, $password, $database);

$nim = $_GET['nim'];
$sql = "SELECT * FROM mahasiswa WHERE nim=$nim";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="old_nim" value="<?= $data['nim']; ?>">
        <label>NIM: <input type="text" name="nim" value="<?= $data['nim']; ?>" required></label><br><br>
        <label>Nama: <input type="text" name="nama" value="<?= $data['nama']; ?>" required></label><br><br>
        <label>Umur: <input type="number" name="umur" value="<?= $data['umur']; ?>" required></label><br><br>
        <button type="submit">Update</button>
    </form>
    <br>
    <a href="detail_mahasiswa.php">Kembali</a>
</body>
</html>
