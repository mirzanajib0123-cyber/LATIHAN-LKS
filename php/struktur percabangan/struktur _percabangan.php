<!-- Penentuan Predikat Nilai Dengan if-elseif-else -->

<?php
$nilai = 50;

if ($nilai >= 85) {
    $predikat = "A (Sangat Baik)";
} elseif ($nilai >= 75) {
    $predikat = "B (Baik)";
} elseif ($nilai >= 60) {
    $predikat = "(Cukup)";
} else {
    $predikat = "(D Belajar Lagi Dekkkk🗿)";
}

echo "Nilai Anda : $nilai | predikat : $predikat";
?>