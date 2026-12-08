<?php
require_once 'proses.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Kafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!-- FORM KASIR -->
    <div class="box">
        <h2>Kasir Kafe</h2>
        <p class="info-diskon">
            * Diskon 10% min. belanja Rp 100.000 <br>
            * Diskon 20% min. belanja Rp 250.000 <br>
            * Tambah Diskon Member 5% <br>
        </p>

        <form method="POST" action="">
            <label><strong>Nama Pelanggan: </strong></label><br>
            <input type="text" name="nama_pelanggan" class="input-nama" placeholder="Masukan Nama..." required><br>

            <label>
                <input type="checkbox" name="is_member" value="1"> <strong>Pelanggan Member (+Diskon 5%)</strong>
            </label>
            <br><br>

            <table>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                </tr>
                <?php foreach ($daftar_menu as $kode => $item): ?>
                    <tr>
                        <td><?= $item['nama']; ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <input type="number" name="qty[<?= $kode; ?>]" value="0" min="0">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <label><strong>Nominal Uang Dibayar (Rp):</strong></label><br>
            <input type="number" name="uang_bayar" class="input-bayar" placeholder="Contoh: 100000" min="0" required><br><br>

            <button type="submit" name="proses_bayar">Proses Bayar</button>
        </form>
    </div>

    <!-- HASIL NOTA PEMBAYARAN -->
    <?php if ($transaksi_selesai): ?>    
        <div class="nota">
            <div class="nota-header">
                <strong>KOPI DAN KUE NUSANTARA</strong><br>
                Jl. Merdeka No. 123<br>
                ================================
            </div>

            <p class="nota-info">
                Tanggal   : <?= date("d-m-Y H:i"); ?><br>
                Pelanggan : <?= $nama_pelanggan; ?><br>
                Status    : <?= $is_member ? "MEMBER" : "Reguler"; ?>
            </p>

            <div class="garis"></div>

            <?php if (empty($item_dibeli)): ?>
                <p><em>Tidak ada menu yang dipilih.</em></p>
            <?php else: ?>
                <table class="tabel-nota">
                    <?php foreach ($item_dibeli as $beli): ?>
                    <tr>
                        <td colspan="2" class="item-nama"><strong><?= $beli['nama']; ?></strong></td>
                    </tr>
                    <tr>
                        <td class="item-detail"><?= $beli['qty']; ?> x Rp <?= number_format($beli['harga'], 0, ',', '.'); ?></td>
                        <td class="kanan item-detail">Rp <?= number_format($beli['total'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <div class="garis"></div>

                <table class="tabel-nota">
                    <tr>
                        <td class="no-border">Subtotal</td>
                        <td class="kanan no-border">Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <td class="no-border">Diskon Belanja (<?= $persen_belanja; ?>%)</td>
                        <td class="kanan no-border">- Rp <?= number_format($diskon_belanja, 0, ',', '.'); ?></td>
                    </tr>
                    <?php if ($is_member): ?>
                    <tr>
                        <td class="no-border">Diskon Member (5%)</td>
                        <td class="kanan no-border">- Rp <?= number_format($diskon_member, 0, ',', '.'); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td class="total-akhir"><strong>TOTAL BAYAR</strong></td>
                        <td class="kanan total-akhir"><strong>Rp <?= number_format($total_bayar, 0, ',', '.'); ?></strong></td>
                    </tr>
                    <tr>
                        <td class="no-border">Tunai / Dibayar</td>
                        <td class="kanan no-border">Rp <?= number_format($uang_bayar, 0, ',', '.'); ?></td>
                    </tr>
                    <?php if ($uang_kurang): ?>
                    <tr>
                        <td colspan="2" class="peringatan-kurang">
                            Uang bayar kurang Rp <?= number_format(abs($kembalian), 0, ',', '.'); ?>!
                        </td>
                    </tr>
                    <?php else: ?>
                    <tr>
                        <td class="no-border"><strong>Kembalian</strong></td>
                        <td class="kanan no-border"><strong>Rp <?= number_format($kembalian, 0, ',', '.'); ?></strong></td>
                    </tr>
                    <?php endif; ?>
                </table>
            <?php endif; ?>

            <div class="garis"></div>
            <div class="nota-footer">
                Terima Kasih Atas Kunjungan Anda!<br>
                Selamat Menikmati
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
