<?php
$nama_toko = "Toko Maju Jaya";

function hitungTotal($harga_barang) {

    global $nama_toko;
    echo "Selamat Datang di $nama_toko" . "<br>";

    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;

    echo "Transaksi ke-$jumlah_transaksi | Harga: Rp" . number_format($harga_barang, 0, ',', '.') . "<br>";
    echo "-----------------------------------<br>";
}

hitungTotal(50000);
hitungTotal(125000);
hitungTotal(75000);

?>