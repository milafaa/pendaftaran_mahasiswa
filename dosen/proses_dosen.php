<?php
include("../config.php");

if(isset($_POST['daftar'])){

        $nama = $_POST['nama'];
        $nip = $_POST['nidn'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $email = $_POST['email'];
        $alamat = $_POST['alamat'];
       

        $sql = "INSERT INTO dosen (nama, nidn, jenis_kelamin, email, alamat) VALUE ('$nama', '$nidn', '$jenis_kelamin', '$email', '$alamat')";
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