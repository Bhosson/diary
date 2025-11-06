<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM diary WHERE id=$id"));
?>

<h2>Edit Catatan</h2>
<form method="post">
  <label>Tanggal:</label><br>
  <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required><br><br>

  <label>Judul:</label><br>
  <input type="text" name="judul" value="<?= $data['judul'] ?>" required><br><br>

  <label>Isi Catatan:</label><br>
  <textarea name="isi" rows="5" cols="40" required><?= $data['isi'] ?></textarea><br><br>

  <input type="submit" name="update" value="Update">
  <a href="index.php">Kembali</a>
</form>

<?php
if(isset($_POST['update'])){
  $tanggal = $_POST['tanggal'];
  $judul   = $_POST['judul'];
  $isi     = $_POST['isi'];

  mysqli_query($conn, "UPDATE diary SET tanggal='$tanggal', judul='$judul', isi='$isi' WHERE id=$id");
  header("Location: index.php");
}
?>
