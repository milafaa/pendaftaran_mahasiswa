<?php
include("../config.php");

if(isset($_POST['daftar'])){

        $kode = $_POST['kode'];
        $nama = $_POST['nama'];
        $sks = $_POST['sks'];

        $sql = "INSERT INTO matakuliah (kode, nama, sks) VALUE ('$kode', '$nama', '$sks')";
        $query = mysqli_query($db, $sql);

        if( $query ) {
            header('Location: ../index.php?status=sukses');
        } else {
            header('Location: ../index.php?status=gagal');
        }


} else {
    die("Akses dilarang...");
}
?>