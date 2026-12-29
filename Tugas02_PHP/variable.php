<?php
    // 1. Deklarasi variabel
    $namproduk = "Es Teh Jumbo";
    $hargasatuan = 8000;
    $jumlahBeli = 3;
    $diskonpersen = 0.1;
    $tersedia = true;
    $varianrasa = ["Original", "Lemon", "Lychee"];

    // 2. Perhitungan transaksi
    $subtotal = $hargasatuan * $jumlahBeli;
    $potongan = $subtotal * $diskonpersen;
    $totalbayar = $subtotal - $potongan;

    // 3. Menampilkan ringkasan transaksi
    echo "<h2>RINGKASAN TRANSAKSI</h2>";

    echo "Nama Produk: " . $namproduk . "<br>";
    echo "Harga Satuan: Rp " . number_format($hargasatuan, 0, ',', '.') . "<br>";
    echo "Jumlah Beli: " . $jumlahBeli . "<br>";
    echo "Diskon: " . ($diskonpersen * 100) . "%<br>";
    echo "Status Tersedia: " . ($tersedia ? "Ya" : "Tidak") . "<br>";

    echo "Varian Rasa: " . implode(", ", $varianrasa) . "<br>";

    echo "<hr>";

    echo "Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "<br>";
    echo "Potongan: Rp " . number_format($potongan, 0, ',', '.') . "<br>";

    echo "<b>Total Bayar: Rp " . number_format($totalbayar, 0, ',', '.') . "</b><br>";

    // 4. Bukti inspeksi tipe data
    echo "<h2>BUKTI INSPEKSI TIPE DATA</h2>";

    var_dump($namproduk);
    echo "<br>";

    var_dump($hargasatuan);
    echo "<br>";

    var_dump($jumlahBeli);
    echo "<br>";

    var_dump($diskonpersen);
    echo "<br>";

    var_dump($tersedia);
    echo "<br>";

    var_dump($varianrasa);
    echo "<br>";

   var_dump($subtotal);
   echo "<br>";

   var_dump($potongan);
   echo "<br>";

   var_dump($totalbayar);
?>
