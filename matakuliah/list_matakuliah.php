<?php include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Mata Kuliah | Universitas Coding</title>
</head>

<body>
    <header>
        <h3>Daftar Mata Kuliah</h3>
    </header>

    <nav>
        <a href="form_daftar_matakuliah.php">[+] Tambah Baru</a>
    </nav>

    <br>

    <table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Kode</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>

    <?php
    $sql = "SELECT * FROM matakuliah";
    $query = mysqli_query($db, $sql);

    while($matakuliah = mysqli_fetch_assoc($query)){
        echo "<tr>";

        echo "<td>".$matakuliah['Id']."</td>";
        echo "<td>".$matakuliah['Kode']."</td>";
        echo "<td>".$matakuliah['Nama']."</td>";
        echo "<td>".$matakuliah['Sks']."</td>";
        

        echo "<td>";
        echo "<a href='form_edit_matakuliah.php?id=".$matakuliah['Id']."'>Edit</a> | ";
        echo "<a href='hapus_dosen.matakuliah.php?id=".$matakuliah['Id']."'>Hapus</a>";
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


