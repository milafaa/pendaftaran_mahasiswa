<?php
include("config.php");

if (isset($_POST['submit'])) {
    $id_mahasiswa = $_POST['id_mahasiswa'];
    $id_dosen = $_POST['id_dosen'];
    $id_matakuliah = $_POST['id_matakuliah'];

    if ($id_mahasiswa && $id_dosen && $id_matakuliah) {
        $sql = "INSERT INTO perkuliahan (id_mahasiswa, id_dosen, id_matakuliah)
                VALUES ('$id_mahasiswa', '$id_dosen', '$id_matakuliah')";
        $query = mysqli_query($db, $sql);

        if ($query) {
            echo "<p>Data perkuliahan berhasil ditambahkan</p>";
            echo "<a href='perkuliahan.php'>Kembali ke Data Perkuliahan</a>";
        } else {
            echo "<p>Gagal menambahkan data: " . mysqli_error($db) . "</p>";
            echo "<a href='tambah_perkuliahan.php'>Kembali</a>";
        }
    } else {
        echo "<p>Semua field wajib diisi!</p>";
    }
}   else {
    header('Location: tambah_perkuliahan.php');
    exit;
}
?>