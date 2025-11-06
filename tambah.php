<?php include 'config.php'; ?>
<h2>Tambah Catatan Baru</h2>
<form method="post">
  <label>Tanggal:</label><br>
  <input type="date" name="tanggal" required><br><br>

  <label>Judul:</label><br>
  <input type="text" name="judul" required><br><br>

  <label>Isi Catatan:</label><br>
  <textarea name="isi" rows="5" cols="40" required></textarea><br><br>

  <input type="submit" name="submit" value="Simpan">
  <a href="index.php">Kembali</a>
</form>

<?php
if(isset($_POST['submit'])){
  $tanggal = $_POST['tanggal'];
  $judul   = $_POST['judul'];
  $isi     = $_POST['isi'];

  mysqli_query($conn, "INSERT INTO diary (tanggal, judul, isi)
                       VALUES ('$tanggal', '$judul', '$isi')");
  header("Location: index.php");
}
?>
