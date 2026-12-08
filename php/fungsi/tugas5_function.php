<!-- Penugasan 5 - Fungsi Konversi Suhu & Kelulusan -->
<?php
// 1. Fungsi Konversi suhu dari Celcius ke Farenheit
function celciusToFarenheit($celcius) {
    $farenheit = ($celcius * 9/5) +32;
    return $farenheit;
}

// 2. Fungsi Cek Kelulusan
function cekKelulusan($nilai) {
    if ($nilai >= 70) {
        return "Anda LULUS";
    } else {
        return "Anda TIDAK LULUS";
    }
}

// --- Pemanggil Fungsi dengan Data Uji Bervariasi ---

echo "<h2>1. uji Fungsi Konversi Suhu</h2>";
$suhu1 = 0;
$suhu2 = 25;
$suhu3 = 100;

echo "$suhu1 &edeg;C = ". celciusToFarenheit($suhu1) . " &deg;F <br>";
echo "$suhu2 &edeg;C = ". celciusToFarenheit($suhu2) . " &deg;F <br>";
echo "$suhu3 &edeg;C = ". celciusToFarenheit($suhu3) . " &deg;F <br>";

echo "<br>";

echo "<h2>2. Uji Fungsi Cek Kelulusan</h2>";
$nilai1 = 85;
$nilai2 = 70;
$nilai3 = 64;

echo "Nilai $nilai1 : " . cekKelulusan($nilai1) . "<br>";
echo "Nilai $nilai2 : " . cekKelulusan($nilai2) . "<br>";
echo "Nilai $nilai3 : " . cekKelulusan($nilai3) . "<br>";
?>