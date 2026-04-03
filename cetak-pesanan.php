<?php
include("./admin/koneksi.php");

// Ambil pesanan terakhir
$sql = $koneksi->query("SELECT * FROM penjualan ORDER BY PenjualanID DESC LIMIT 1");
$data = $sql->fetch_assoc();
$penjualanID = $data['PenjualanID'];
$tanggal = $data['TanggalPenjualan'];

// Ambil data pelanggan
$sql2 = $koneksi->query("SELECT * FROM pelangggan WHERE PelangganID='".$penjualanID."'");
$pelanggan = $sql2->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Pesanan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 70%; margin: auto; padding-top: 20px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <h2>Struk Pesanan</h2>
        <p><strong>Tanggal:</strong> <?php echo $tanggal; ?></p>
        <p><strong>Nama Pelanggan:</strong> <?php echo $pelanggan['NamaPelanggan']; ?></p>
        <p><strong>No. HP:</strong> <?php echo $pelanggan['NomerTelepon']; ?></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql3 = $koneksi->query("SELECT * FROM detailpenjualan WHERE DetailID='".$penjualanID."'");
                $no = 1;
                $grandTotal = 0;

                while($item = $sql3->fetch_assoc()) {
                    $produkQuery = $koneksi->query("SELECT * FROM produk WHERE ProdukID='".$item['ProdukID']."'");
                    $produk = $produkQuery->fetch_assoc();
                    $subtotal = $item['JumlahProduk'] * $produk['Harga'];
                    $grandTotal += $subtotal;
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $produk['NamaProduk']; ?></td>
                    <td><?php echo $item['JumlahProduk']; ?></td>
                    <td>Rp. <?php echo number_format($produk['Harga']); ?></td>
                    <td>Rp. <?php echo number_format($subtotal); ?></td>
                </tr>
                <?php } ?>
                <tr>
                    <td colspan="4" class="text-right"><strong>Total:</strong></td>
                    <td><strong>Rp. <?php echo number_format($grandTotal); ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
