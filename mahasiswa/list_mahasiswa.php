<?php
include("../config.php");

if (isset($_GET['filter'])) {
    $filter = $_GET['filter'];
    $sql = "SELECT * FROM mahasiswa WHERE Jenis_kelamin = '$filter'";
} else {
    $sql = "SELECT * FROM mahasiswa";
}
$query = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Mahasiswa Baru | Universitas Coding</title>
</head>

<body>
    <header>
        <h3>Mahasiswa yang sudah mendaftar</h3>
    </header>

    <nav>
        <a href="form_daftar.php">[+] Tambah Baru</a>
        <a href="list_mahasiswa.php?filter=laki-laki">laki-laki</a>
        <a href="list_mahasiswa.php?filter=perempuan">perempuan</a>
    </nav>

    <br>

    <table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>Nim</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>No Hp</th>
            <th>Email</th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>

    <?php
    // $sql = "SELECT * FROM dosen";
    // $query = mysqli_query($db, $sql);
    
    while($mahasiswa = mysqli_fetch_assoc($query)){
        echo "<tr>";

        echo "<td>".$mahasiswa['Id']."</td>";
        echo "<td>".$mahasiswa['Nama']."</td>";
        echo "<td>".$mahasiswa['Nim']."</td>";
        echo "<td>".$mahasiswa['Jenis_kelamin']."</td>";
        echo "<td>".$mahasiswa['Alamat']."</td>";
        echo "<td>".$mahasiswa['No_Hp']."</td>";
        echo "<td>".$mahasiswa['Email']."</td>";

        echo "<td>";
        echo "<a href='form_edit.php?id=".$mahasiswa['Id']."'>Edit</a> | ";
        echo "<a href='hapus.php?id=".$mahasiswa['Id']."'>Hapus</a>";
        echo "</td>";

        echo "</tr>";
        }
        ?>
    
    </tbody>
    </table>

        <p>Total: <?php echo mysqli_num_rows($query) ?></p>

        <p>
            <a href = '../index.php' class = "btn-kembali"> Kembali ke menu </a>
        </p>
        
    </body>
</html>


