<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Mahasiswa Baru | Universitas Coding </title>
</head>

<body>
    <header>
        <h1>Pendaftaran Mahasiswa Baru</h1>
        <h2>Universitas Coding</h2>
    </header>

    <h4>Menu</h4>
    <nav>
        <ul>
            <li><a href="mahasiswa/form_daftar.php">Daftar Mahasiswa Baru</a></li>
            <li><a href="mahasiswa/list_mahasiswa.php">List Mahasiswa</a></li>
            <li><a href="dosen/form_daftar_dosen.php">Daftar Dosen</a></li>
            <li><a href="dosen/list_dosen.php">List Dosen</a></li>
            <li><a href="matakuliah/form_daftar_matakuliah.php">Daftar Mata Kuliah</a></li>
            <li><a href="matakuliah/list_matakuliah.php">List Mata Kuliah</a></li>
            <li><a href="perkuliahan.php">Data Perkuliahan</a></li>
        </ul>
    </nav>

    </body>
</html>

<?php if(isset($_GET['status'])): ?>
    <p>
        <?php
        if($_GET['status'] == 'sukses'){
            echo "Pendaftaran berhasil!";
        }else {
            echo "Pendaftaran gagal";
        }
    ?>
    </p>
    <?php endif; ?>