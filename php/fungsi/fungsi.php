<?php
function hitungLuasPersegiPanjang($panjang, $lebar) {
    $luas = $panjang * $lebar;
    return $luas;
}

function sapaPengguna($nama, $waktu = "pagi") {
    return "selamat $waktu, $nama!";
}

$hasil_luas = hitungLuasPersegiPanjang(12, 5);
echo sapaPengguna("Rina") . "<br>";
echo "Luas bidang adalah: " . $hasil_luas . "cm2";
?> 
