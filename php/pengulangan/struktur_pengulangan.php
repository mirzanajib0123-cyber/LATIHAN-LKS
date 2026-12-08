<?php
// Perulangan for untuk deret angka
echo "Nomor Urut: ";
for ($i = 1; $i <= 5; $i++) {
    echo $i . " ";
}

echo "<br>Daftar Bahasa :<br>";
$bahasa = ["PHP", "JavaScript", "Python", "SQL", "C++"];
foreach ($bahasa as $index => $sistem) {
    $no = $index + 1;
    echo "$no. $sistem <br>";
}

$angka = 7;
for ($angka = 7; $angka >= 2; $angka--) {
    $no = $angka - 1;
    echo "$no ";
}
