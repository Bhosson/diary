<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Diary Harian</title>
<style>
body { font-family: Arial; margin: 30px; background: #f9f9f9; }
table { border-collapse: collapse; width: 100%; background: #fff; }
th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
th { background: #f2f2f2; }
a { text-decoration: none; padding: 6px 10px; border-radius: 4px; }
.add { background: #4CAF50; color: white; }
.edit { background: #2196F3; color: white; }
.delete { background: #f44336; color: white; }
h2 { margin-bottom: 10px; }
</style>
</head>
<body>

<h2>📖 Catatan Diary Harian</h2>
<a href="tambah.php" class="add">+ Tambah Catatan</a>
<br><br>

<table>
<tr>
  <th>No</th>
  <th>Tanggal</th>
  <th>Judul</th>
  <th>Isi</th>
  <th>Aksi</th>
</tr>

<?php
$no = 1;
$result = mysqli_query($conn, "SELECT * FROM diary ORDER BY tanggal DESC");
while($row = mysqli_fetch_assoc($result)) {
  echo "<tr>
          <td>{$no}</td>
          <td>{$row['tanggal']}</td>
          <td>{$row['judul']}</td>
          <td>".nl2br($row['isi'])."</td>
          <td>
            <a href='edit.php?id={$row['id']}' class='edit'>Edit</a>
            <a href='hapus.php?id={$row['id']}' class='delete' onclick='return confirm(\"Hapus catatan ini?\")'>Hapus</a>
          </td>
        </tr>";
  $no++;
}
?>
</table>
</body>
</html>
