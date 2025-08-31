<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "akademik_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_GET['nim'])){
    $nim = $conn->real_escape_string($_GET['nim']);

    $sql = "DELETE FROM mahasiswa WHERE nim='$nim'";

if ($conn->query($sql) === TRUE) {
    header("Location: detail_mahasiswa.php");
    exit;
} else {
    echo "Error: " . $conn->error;
} echo "NIM tidak ditemukan. <a href='detail_mahasiswa.php'>Kembali</a>";
}

$conn->close();
?>
