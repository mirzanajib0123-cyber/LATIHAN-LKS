<!-- Penugasan 1 - Biodata & Perhitungan sederhana -->

<?php
// deslripsi variabel
$nama_barang = "Buku Tulis";
$harga_satuan = "5000";
$jumlah_beli = 4;

// perhitungan hasil ke layar
$total_bayar = $harga_satuan * $jumlah_beli;

// menampilkan hasil ke layar
echo "=== Rincian Pembelian ===" . "<br>";
echo "Nama Barang : " . $nama_barang . "<br>";
echo "Nama Satuan : Rp ". number_format($harga_satuan, 0, ',', '.') . "<br>";
echo "Jumlah Beli :". $jumlah_beli . "<br>";
echo "Total bayar : Rp ". number_format( $total_bayar, 0, ',', '.') . "<br>";
?>