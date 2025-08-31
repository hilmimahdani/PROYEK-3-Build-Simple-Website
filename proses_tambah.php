<?php
// Konfigurasi koneksi
$host = "localhost";
$username = "root";
$password = "";
$database = "akademik_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];

    $sql_insert = "INSERT INTO mahasiswa (nim, nama, umur) VALUES ('$nim', '$nama', '$umur')";

    if ($conn->query($sql_insert) === TRUE) {
        echo "Data berhasil ditambahkan. <a href='detail_mahasiswa.php'>Kembali</a>";
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();  

?>
