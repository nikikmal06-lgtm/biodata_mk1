<?php
session_start();

if (isset($_GET["reset"])) {
    unset($_SESSION["senarai_biodata"]);
    header("Location: papar.php");
    exit();
}

$senarai = $_SESSION["senarai_biodata"] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Profil</title>
    <style>
        body { text-align: center; }
    </style>
</head>
<body>
<?php
echo "<h2>Info Profil</h2>";

if (empty($senarai)) {
    echo "Tiada data disimpan.<br><br>";
} else {
    foreach ($senarai as $i => $data) {
        echo "<b>Rekod #" . ($i + 1) . "</b><br>";
        echo "Nama: " . $data["nama"] . "<br>";
        echo "Pengajian: " . $data["pengajian"] . "<br>";
        echo "Lokasi Kampus: " . $data["lokasi"] . "<br>";
        echo "Matrix Number: " . $data["no_matrix"] . "<br><br>";
    }
}

echo '<a href="index.php">Kembali ke Borang</a> | <a href="papar.php?reset=1">Padam Semua Data</a>';
?>
</body>
</html>