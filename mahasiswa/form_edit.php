<?php

include("../config.php");

if(!isset($_GET['id']) ){
    header('Location: list_mahasiswa.php');

}

$id = $_GET['id'];

$sql = "SELECT * FROM mahasiswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$mahasiswa = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan...");

}

?>

<!DOCTYPE html>
<html>
<head>
    <title> Formulir Edit Mahasiswa | Universitas Coding</title>
</head>

<body>
    <header>
        <h3>Formulir Edit Mahasiswa</h3>
</header>

<form action="proses_edit.php" method="POST">

    <fieldset>

        <input type="hidden" name="id" value="<?php echo $mahasiswa['Id'] ?>" />

    <p>
        <label for="nama">Nama: </label>
        <input type="text" name="nama" placeholder="nama lengkap" value="<?php echo $mahasiswa['Nama'] ?>" />
    </p>
    <p>
        <label for="nim">Nim : </label>
        <input type="text" inputmode="numeric" pattern="[0-9]*" name="nim" placeholder="nim" value="<?php echo $mahasiswa['Nim'] ?>" />
    </p>
    <p>
        <label for="jenis_kelamin">Jenis Kelamin: </label>
        <?php $jenis_kelamin = $mahasiswa['Jenis_kelamin']; ?>
        <label><input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jenis_kelamin == 'laki-laki') ? "checked": "" ?>> Laki-laki</label>
        <label><input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jenis_kelamin == 'perempuan' ) ? "checked": "" ?>> Perempuan</label>
    </p>
    <p>
        <label for="alamat"> Alamat: </label>
        <textarea name="alamat"><?php echo $mahasiswa['Alamat'] ?></textarea>
    </p>
    <p>
        <label for="no_hp">No Hp : </label>
        <input type="tel" name="no_hp" placeholder="contoh: 08123456789" value="<?php echo $mahasiswa['No_Hp'] ?>" />
    </p>
    <p>
        <label for="email">Email : </label>
        <input type="text" name="email" placeholder="email" value="<?php echo $mahasiswa['Email'] ?>" />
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
