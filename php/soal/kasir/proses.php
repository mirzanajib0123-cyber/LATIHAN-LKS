<?php 
// Daftar Menu Makanan dan Minuman (kode => [Nama, Harga])
$daftar_menu = [
    "kopi_hitam"   => ["nama" => "Kopi Hitam Americano", "harga" => 18000],
    "kopi_susu"    => ["nama" => "Es Kopi Susu Gula Aren", "harga" => 22000],
    "matcha_latte" => ["nama" => "Matcha Latte", "harga" => 25000],
    "croissant"    => ["nama" => "Butter Croissant", "harga" => 20000],
    "cheesecake"   => ["nama" => "Burnt Cheesecake", "harga" => 32000],
    "kentang"      => ["nama" => "Kentang Goreng", "harga" => 15000]
];

// Variabel penanda status transaksi
$transaksi_selesai = false;

// Proses perhitungan ketika tombol ditekan
if (isset($_POST['proses_bayar'])) {
    $transaksi_selesai = true;
    $nama_pelanggan    = htmlspecialchars($_POST['nama_pelanggan']);
    $is_member         = isset($_POST['is_member']);
    $pesanan_qty       = $_POST['qty'] ?? [];
    $uang_bayar        = (int)($_POST['uang_bayar'] ?? 0);

    $subtotal    = 0;
    $item_dibeli = [];

    // Hitung total tiap item yang dipesan
    foreach ($pesanan_qty as $kode => $jumlah) {
        $jumlah = (int)$jumlah;
        if ($jumlah > 0 && isset($daftar_menu[$kode])) {
            $nama_item  = $daftar_menu[$kode]['nama'];
            $harga_item = $daftar_menu[$kode]['harga'];
            $total_item = $harga_item * $jumlah;

            $subtotal += $total_item;
            $item_dibeli[] = [
                'nama'  => $nama_item,
                'qty'   => $jumlah,
                'harga' => $harga_item,
                'total' => $total_item
            ];
        }
    }

    // Hitung diskon berdasarkan minimal total belanja
    $diskon_belanja = 0;
    $persen_belanja = 0;
    if ($subtotal >= 250000) {
        $diskon_belanja = 0.20 * $subtotal;
        $persen_belanja = 20;
    } elseif ($subtotal >= 100000) {
        $diskon_belanja = 0.10 * $subtotal;
        $persen_belanja = 10;
    }

    // Hitung diskon khusus member (5%)
    $diskon_member = $is_member ? (0.05 * $subtotal) : 0;

    // Total akhir pembayaran & kembalian
    $total_diskon = $diskon_belanja + $diskon_member;
    $total_bayar  = $subtotal - $total_diskon;
    $kembalian    = $uang_bayar - $total_bayar;
    $uang_kurang  = $uang_bayar < $total_bayar;
}