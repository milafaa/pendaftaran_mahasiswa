<!DOCTYPE html>
<html>
    <head>
        <title>Formulir Penambahan Mata Kuliah | Universitas Coding</title>
    </head>

<body>
    <header>
        <h3>Formulir Pendaftaran Mata Kuliah</h3>
    </header>

    <form action="proses_matakuliah.php" method="POST">
        <fieldset>
       
        <p>
            <label for="kode">Kode : : </label>
            <input type="text" name="kode" placeholder="kode mata kuliah" />
        </p>
        <p>
            <label for="nama">Nama : </label>
            <input type="text" name="nama" placeholder="nama mata kuliah" />
        </p>
        <p>
            <label for="sks">SKS : </label>
            <input type="text" inputmode="numeric" pattern="[0-3]*" name="sks" placeholder="jumlah sks" />
        </p>
        <p>
            <input type="submit" value="daftar" name="daftar" />
        </p>

        </fieldset>
        <p>
            <a href = '../index.php' class = "btn-kembali"> Kembali ke menu </a>
        </p>
    </form>

    </body>

</html>


