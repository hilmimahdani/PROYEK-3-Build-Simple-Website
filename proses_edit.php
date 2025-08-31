<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "akademik_db";

$conn = new mysqli($host, $username, $password, $database);

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$umur = $_POST['umur'];

$sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', umur='$umur' WHERE nim=$nim";
if (mysqli_query($conn, $sql)) {
    echo "Data berhasil diupdate. <a href='detail_mahasiswa.php'>Kembali</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);
?>
