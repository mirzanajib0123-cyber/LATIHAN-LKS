<!-- Penugasan 4 - Tabel Perkalian & Daftar Siswa -->
<?php
// Bagian 1: Menggunakan perulangan for untuk perkalian angka 7 (7 x 1 hingga 7 x 10)
echo "<h2>Tabel Perkalian 7</h2>";
for ($i = 1; $i <=10; $i++) {
    $hasil = 7 * $i;
    echo "7 x $i = $hasil<br>";
}

// Bagian 2: Menggunakan foreach untuk menampilkan minimal 5 nama siswa dari array
echo "<h3>Daftar Nama Siswa</h3>";
$siswa = ["Andi", "Thomas", "Eko", "Ucok", "Sosissika"];

foreach ($siswa as $index => $nama) {
    $no = $index + 1;
    echo "$no . $nama <br>";
}
?>