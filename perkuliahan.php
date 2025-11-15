<?php
include("config.php");

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($db, $_GET['search']);
}

$sql = "SELECT 
            dosen.Nama AS Nama_Dosen,
            matakuliah.Kode AS Kode_Matakuliah,
            matakuliah.Nama AS Nama_Matakuliah, 
            mahasiswa.Nama AS Nama_Mahasiswa, 
            mahasiswa.Jenis_kelamin AS Jenis_Kelamin          
        FROM 
            perkuliahan
        JOIN 
            mahasiswa ON perkuliahan.id_mahasiswa = mahasiswa.Id
        JOIN 
            matakuliah ON perkuliahan.id_matakuliah = matakuliah.Id
        JOIN 
            dosen ON perkuliahan.id_dosen = dosen.Id
        WHERE 
            dosen.Nama LIKE '%$search%' 
            OR matakuliah.Nama LIKE '%$search%'
            OR mahasiswa.Nama LIKE '%$search%'";

$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Perkuliahan</title>
</head>
<body>

<h1>Data Perkuliahan Mahasiswa</h1>

<form method="GET" action="">
    <input type="text" name="search" size="35"
    placeholder="Cari nama dosen / mahasiswa / mata kuliah" value="<?php echo htmlspecialchars($search); ?>">
    <input type="submit" value="Cari">
    <a href="perkuliahan.php">Reset</a>
    <a href="tambah_perkuliahan.php">Daftar</a>
</form>
<br>

<?php
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<table border='1'>";
    echo "<tr>
            <th>Nama Dosen</th>
            <th>Kode Mata Kuliah</th>  
            <th>Nama Mata Kuliah</th>    
            <th>Nama Mahasiswa</th>
            <th>Jenis Kelamin</th>           
          </tr>";
    
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . htmlspecialchars($row["Nama_Dosen"]) . "</td>  
                <td>" . htmlspecialchars($row["Kode_Matakuliah"]) . "</td> 
                <td>" . htmlspecialchars($row["Nama_Matakuliah"]) . "</td>     
                <td>" . htmlspecialchars($row["Nama_Mahasiswa"]) . "</td>
                <td>" . htmlspecialchars($row["Jenis_Kelamin"]) . "</td>
                
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>Tidak ada data perkuliahan ditemukan</p>";
}

?>
<p>
    <a href = 'index.php' class = "btn-kembali"> Kembali ke menu </a>
</p>
</body>
</html>
