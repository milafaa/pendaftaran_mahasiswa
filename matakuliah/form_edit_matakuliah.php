<?php

include("../config.php");

if(!isset($_GET['id']) ){
    header('Location: list_matakuliah.php');

}

$id = $_GET['id'];

$sql = "SELECT * FROM matakuliah WHERE id=$id";
$query = mysqli_query($db, $sql);
$matakuliah = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan...");

}

?>

<!DOCTYPE html>
<html>
<head>
    <title> Formulir Edit Mata Kuliah | Universitas Coding</title>
</head>

<body>
    <header>
        <h3>Formulir Edit Mata Kuliah</h3>
</header>

<form action="proses_edit_matakuliah.php" method="POST">

    <fieldset>

        <input type="hidden" name="id" value="<?php echo $matakuliah['Id'] ?>" />

    <p>
        <label for="kode">Kode : </label>
        <input type="text" name="kode" placeholder="Kode Mata kuliah" value="<?php echo $matakuliah['Kode'] ?>" />
    </p>
        <p>
        <label for="nama">Nama: </label>
        <input type="text" name="nama" placeholder="nama mata kuliah" value="<?php echo $matakuliah['Nama'] ?>" />
    </p>
    <p>
        <label for="sks">SKS : </label>
        <input type="type" inputmode="numeric" pattern="[0-3]*" name="sks" placeholder="jumlah SKS" value="<?php echo $matakuliah['Sks'] ?>" />
    </p>
    <p>
        <input type="submit" value="simpan" name="simpan" />
    </p>

        </fieldset>

    </form>

    </body>

</html>
