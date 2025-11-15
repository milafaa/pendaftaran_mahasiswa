<?php include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Dosen Baru | Universitas Coding</title>
</head>

<body>
    <header>
        <h3>Dosen yang sudah mendaftar</h3>
    </header>

    <nav>
        <a href="form_daftar_dosen.php">[+] Tambah Baru</a>
    </nav>

    <br>

    <table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>Nidn</th>
            <th>Jenis Kelamin</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>

    <?php
    $sql = "SELECT * FROM dosen";
    $query = mysqli_query($db, $sql);

    while($dosen = mysqli_fetch_assoc($query)){
        echo "<tr>";

        echo "<td>".$dosen['Id']."</td>";
        echo "<td>".$dosen['Nama']."</td>";
        echo "<td>".$dosen['Nidn']."</td>";
        echo "<td>".$dosen['Jenis_kelamin']."</td>";
        echo "<td>".$dosen['Email']."</td>";
        echo "<td>".$dosen['Alamat']."</td>";
        

        echo "<td>";
        echo "<a href='form_edit_dosen.php?id=".$dosen['Id']."'>Edit</a> | ";
        echo "<a href='hapus_dosen.php?id=".$dosen['Id']."'>Hapus</a>";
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


