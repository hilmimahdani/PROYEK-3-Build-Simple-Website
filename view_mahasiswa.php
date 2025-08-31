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
    <title>Detail Mahasiswa</title>
</head>
<body>
    <h2>Detail Mahasiswa</h2>
    <p><b>NIM:</b> <?= $data['nim']; ?></p>
    <p><b>Nama:</b> <?= $data['nama']; ?></p>
    <p><b>Umur:</b> <?= $data['umur']; ?></p>
    <br>
    <a href="detail_mahasiswa.php">Kembali</a>
</body>
</html>
<?php mysqli_close($conn); ?>
