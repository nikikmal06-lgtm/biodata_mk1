<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["senarai_biodata"][] = [
        "nama" => $_POST["nama"] ?? "",
        "pengajian" => $_POST["pengajian"] ?? "",
        "lokasi" => $_POST["lokasi"] ?? "",
        "no_matrix" => $_POST["no_matrix"] ?? ""
    ];
}

header("Location: papar.php");
exit();
?>