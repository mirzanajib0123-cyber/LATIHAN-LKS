<!-- Penugasan 3 - kalkulator Diskon Belanja -->
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Diskkon</title>
</head>
<body>
    <ul>
        <li>min Rp 500.000 Diskon 20%</li>
        <li>min RP 250.000 Diskon 10%</li>
        <li>Di bawah Rp 250.000: Tidak mendapat diskon</li>
    </ul>
    <br><br>

    <h2>Masukan Total Belanja anda di sini</h2>

    <form method="POST" action="">
        <input type="number" name="total_belanja" required>
        <button type="submit" name="hitung">hitung diskon</button>
    </form>



    <?php
    if (isset($_POST['hitung'])) {
        $total_belanja = $_POST['total_belanja'];
        $diskon = 0;

        if ($total_belanja >= 500000) {
            $diskon = 0.20 * $total_belanja;
        } elseif ($total_belanja >= 250000) {
            $diskon = 0.10 * $total_belanja;
        } else {
            $diskon = 0;
        }

    $total_bayar = $total_belanja - $diskon;

    echo "<br>";
    echo "Total Belanja : Rp " . number_format($total_belanja, 0, ',', '.') . "<br>";
    echo "Diskon :Rp " . number_format($diskon, 0, ',', '.') . "<br>";
    echo "<strong>Total Bayar : Rp " . number_format($total_bayar,0, ',', '.') . "</strong>";
    }
    ?>

</body>
</html>