<?php
include("../config.php");

if(isset($_POST['simpan'])){

    $id = $_POST['id'];
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $sks = $_POST['sks'];

    $sql = "UPDATE matakuliah SET kode='$kode', nama='$nama', sks='$sks' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if( $query ) {

        header('Location: list_matakuliah.php');
    
    } else {

        die("Gagal menyimpan perubahan...");
        
    }

} else {
    die("Akses dilarang...");
}

?>
