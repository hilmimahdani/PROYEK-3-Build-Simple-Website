<?php
//Konfigurasi koneksi
$host = "localhost";
$username = "root";        //ganti jika user MySQL berbeda
$password = "";    //ganti jika ada password
$database = "akademik_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}

$cari = "";

if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $sql = "SELECT * FROM mahasiswa
            WHERE nim LIKE '%$cari%' OR nama LIKE '%$cari%'
            ORDER BY nim ASC";
} else {
$sql = "SELECT nim, nama, umur FROM mahasiswa ORDER BY nim ASC"; 
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<body>
    <title>Daftar Mahasiswa</title>

    <!-- Form Cari -->
     <form method="get" action="">
        <input type="text" name="cari" placeholder="Cari NIM atau Nama" value="<?= $cari ?>">
        <button type="submit">Cari</button>
        <a href="detail_mahasiswa.php">Reset</a>
    </form>

    <br>
    <a href="tambah_mahasiswa.php">Tambah Data</a>
    <br><br>

    <!-- Tabel Data Mahasiswa-->
     <table border ="1" cellpading="5" cellspacing="0">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Aksi</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['nim']; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['umur']; ?></td>
                <td>
                    <a href="view_mahasiswa.php?nim=<?= urlencode($row['nim']); ?>">View</a> 
                    <a href="edit_mahasiswa.php?nim=<?= urlencode($row['nim']); ?>">Edit</a>  
                    <a href="delete_mahasiswa.php?nim=<?= urlencode($row['nim']); ?>">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Tidak ada data mahasiswa.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>
