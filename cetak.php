<?php
// Jumlah karakter lebar per baris untuk kertas 9.5 inch @10 CPI
$lebar = 80;

// Fungsi untuk teks rata tengah
function centerText($text, $width = 80) {
    return str_pad($text, $width, ' ', STR_PAD_BOTH);
}

// Baris-baris isi nota
$lines = [];

// Header
$lines[] = centerText("TOKO MAKMUR SENTOSA", $lebar);
$lines[] = centerText("Jl. Kenangan No. 42, Jakarta", $lebar);
$lines[] = centerText("Telp: (021) 1234567", $lebar);
$lines[] = str_repeat('-', $lebar);

// Info Transaksi
$lines[] = centerText("NOTA PENJUALAN", $lebar);
$lines[] = "Tanggal  : " . date("d-m-Y");
$lines[] = "No. Nota : 000123";
$lines[] = str_repeat('-', $lebar);

// Daftar Barang
$lines[] = "Qty  Nama Barang                Harga     Jumlah";
$lines[] = "------------------------------------------------";
$lines[] = " 1   Sabun Cuci Botol 1L        15.000    15.000";
$lines[] = " 2   Sikat Gigi Anak            5.000     10.000";
$lines[] = " 3   Pasta Gigi 100g            7.500     22.500";

// Total
$lines[] = str_repeat('-', $lebar);
$lines[] = str_pad("Total", 40, ' ', STR_PAD_LEFT) . str_pad("Rp. 47.500", 40, ' ', STR_PAD_LEFT);

// Footer
$lines[] = str_repeat('-', $lebar);
$lines[] = centerText("Terima kasih atas kunjungan Anda!", $lebar);
$lines[] = centerText("Barang yang sudah dibeli tidak dapat dikembalikan.", $lebar);

// Tambahkan baris kosong agar pas 20–25 baris
while (count($lines) < 25) {
    $lines[] = "";
}

// Simpan ke file
$filename = "nota_penjualan.txt";
file_put_contents($filename, implode(PHP_EOL, $lines));

echo "Nota berhasil dibuat di file: $filename";
?>
