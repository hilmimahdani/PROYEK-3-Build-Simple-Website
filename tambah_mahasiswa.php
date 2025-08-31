<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
</head>
<body>
    <h3>Tambah Mahasiswa</h3>
  <form action="proses_tambah.php" method="post">
    <label>NIM: <input type="text" name="nim" required></label><br><br>
    <label>Nama: <input type="text" name="nama" required></label><br><br>
    <label>Umur: <input type="number" name="umur" required></label><br><br>
    <button type="submit">Simpan</button>
  </form>
  <br>
  <a href="detail_mahasiswa.php">Kembali</a>
</body>
</html>