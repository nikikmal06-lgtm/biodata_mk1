<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Pelajar</title>  
    <style>
        body { text-align: center; }    
    </style>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>
    <form method="POST" action="proses.php">
        Nama: <input type="text" name="nama" value=""><br><br>
        Pengajian: <input type="text" name="pengajian" value=""><br><br>
        Lokasi Kampus: <input type="text" name="lokasi" value=""><br><br>
        Matrix Number: <input type="text" name="no_matrix" value=""><br><br>
        <button type="submit">Simpan & Papar</button>
    </form>
    <br>
    <a href="papar.php">Lihat Data</a>
</body>
</html>