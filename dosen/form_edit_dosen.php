<?php

include("../config.php");

if(!isset($_GET['id']) ){
    header('Location: list_dosen.php');

}

$id = $_GET['id'];

$sql = "SELECT * FROM dosen WHERE id=$id";
$query = mysqli_query($db, $sql);
$dosen = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan...");

}

?>

<!DOCTYPE html>
<html>
<head>
    <title> Formulir Edit Dosen | Universitas Coding</title>
</head>

<body>
    <header>
        <h3>Formulir Edit Dosen</h3>
</header>

<form action="proses_edit_dosen.php" method="POST">

    <fieldset>

        <input type="hidden" name="id" value="<?php echo $dosen['Id'] ?>" />

    <p>
        <label for="nama">Nama: </label>
        <input type="text" name="nama" placeholder="nama lengkap" value="<?php echo $dosen['Nama'] ?>" />
    </p>
    <p>
        <label for="nidn">Nidn : </label>
        <input type="text" inputmode="numeric" pattern="[0-9]*" name="nidn" placeholder="nidn" value="<?php echo $dosen['Nidn'] ?>" />
    </p>
    <p>
        <label for="jenis_kelamin">Jenis Kelamin: </label>
        <?php $jenis_kelamin = $dosen['Jenis_kelamin']; ?>
        <label><input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jenis_kelamin == 'laki-laki') ? "checked": "" ?>> Laki-laki</label>
        <label><input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jenis_kelamin == 'perempuan' ) ? "checked": "" ?>> Perempuan</label>
    </p>
    <p>
        <label for="email">Email : </label>
        <input type="text" name="email" placeholder="email" value="<?php echo $dosen['Email'] ?>" />
    </p>
    <p>
        <label for="alamat"> Alamat: </label>
        <textarea name="alamat"><?php echo $dosen['Alamat'] ?></textarea>
    </p>
     <p>
        <input type="submit" value="simpan" name="simpan" />
    </p>

        </fieldset>
    <p>
        <a href = '../index.php' class = "btn-kembali"> Kembali ke menu </a>
    </p>
    </form>

    </body>

</html>
