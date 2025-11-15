<?php
include("config.php");

$mahasiswa = mysqli_query($db, "SELECT Id, Nama FROM mahasiswa");
$dosen = mysqli_query($db, "SELECT Id, Nama FROM dosen");
$matakuliah = mysqli_query($db, "SELECT Id, Nama FROM matakuliah");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Perkuliahan</title>
</head>
<body>

<h1>Tambah Data Perkuliahan</h1>

<form method="POST" action="proses_tambah_perkuliahan.php">

    <label>Mahasiswa:</label><br>
    <select name="id_mahasiswa" required>
        <option value="">Pilih Mahasiswa</option>
        <?php while($m = mysqli_fetch_assoc($mahasiswa)): ?>
            <option value="<?= $m['Id'] ?>"><?= htmlspecialchars($m['Nama']) ?></option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <label>Dosen:</label><br>
    <select name="id_dosen" required>
        <option value="">Pilih Dosen</option>
        <?php while($d = mysqli_fetch_assoc($dosen)): ?>
            <option value="<?= $d['Id'] ?>"><?= htmlspecialchars($d['Nama']) ?></option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <label>Mata Kuliah:</label><br>
    <select name="id_matakuliah" required>
        <option value="">Pilih Mata Kuliah</option>
        <?php while($mk = mysqli_fetch_assoc($matakuliah)): ?>
            <option value="<?= $mk['Id'] ?>"><?= htmlspecialchars($mk['Nama']) ?></option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<br>

<a href="perkuliahan.php">Kembali ke Data Perkuliahan</a>
<br>

<a href = 'index.php' class = "btn-kembali"> Kembali ke menu </a>

</body>
</html>
