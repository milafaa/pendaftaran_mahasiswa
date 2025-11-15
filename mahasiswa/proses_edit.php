<?php
include("../config.php");

if(isset($_POST['simpan'])){

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];

    $sql = "UPDATE mahasiswa SET nama='$nama', nim='$nim', jenis_kelamin='$jenis_kelamin', alamat='$alamat', no_hp='$no_hp', email='$email' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if( $query ) {

        header('Location: list_mahasiswa.php');
    
    } else {

        die("Gagal menyimpan perubahan...");
        
    }

} else {
    die("Akses dilarang...");
}

?>
