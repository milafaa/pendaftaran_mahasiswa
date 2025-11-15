<?php
include("../config.php");

if(isset($_POST['daftar'])){

        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $alamat = $_POST['alamat'];
        $no_hp = $_POST['no_hp'];
        $email = $_POST['email'];

        $sql = "INSERT INTO mahasiswa (nama, nim, jenis_kelamin, alamat, no_hp, email) VALUE ('$nama', '$nim', '$jenis_kelamin', '$alamat', '$no_hp', '$email')";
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