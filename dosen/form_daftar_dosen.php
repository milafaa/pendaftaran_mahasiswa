<!DOCTYPE html>
<html>
    <head>
        <title>Formulir Pendaftaran Dosen Baru | Universitas Coding</title>
    </head>

<body>
    <header>
        <h3>Formulir Pendaftaran Dosen Baru</h3>
    </header>

    <form action="proses_dosen.php" method="POST">
        <fieldset>
       
        <p>
            <label for="nama">Nama : </label>
            <input type="text" name="nama" placeholder="nama lengkap" />
        </p>
        <p>
            <label for="nidn">Nidn : </label>
            <input type="text" inputmode="numeric" pattern="[0-9]*" name="nidn" placeholder="nidn" />
        </p>
        <p>
            <label for="jenis_kelamin">Jenis Kelamin : </label>
            <label><input type="radio" name="jenis_kelamin" value="laki-laki"> Laki-Laki</label>
            <label><input type="radio" name="jenis_kelamin" value="perempuan"> Perempuan</label>
        </p>
        <p>
            <label for="email">Email : </label>
            <input type="text" name="email" placeholder="Email" />
        </p>
         <p>
            <label for="alamat">Alamat : </label>
            <textarea name="alamat"></textarea>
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


