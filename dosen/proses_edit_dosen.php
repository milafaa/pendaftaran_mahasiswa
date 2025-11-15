<?php
include("../config.php");

if(isset($_POST['simpan'])){

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nip = $_POST['nidn'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    

    $sql = "UPDATE dosen SET nama='$nama', nidn='$nidn', jenis_kelamin='$jenis_kelamin', email='$email', alamat='$alamat' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if( $query ) {

        header('Location: list_dosen.php');
    
    } else {

        die("Gagal menyimpan perubahan...");
        
    }

} else {
    die("Akses dilarang...");
}

?>
