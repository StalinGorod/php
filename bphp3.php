<?php

// $jajan = 1000;
// if ($jajan > 10000) {
//     echo "Anda Dapat Hadiah!";
// }

// $umur = 19;
// if ($umur < 18) {
//     echo "Kamu Tidak Boleh Membuka Situs Ini";
// } else {
//     echo "Selamat Datang Di Website Kami";
// }

$time = date("d");
echo "<p>Sekarang Sudah Tanggal " . $time . ", itu tandanya:</p>";
if ($time >= "10") {
    echo "Uang Masih Cukup";
} elseif ($time <= "25") {
    echo "Harus Hemat";
} else {
    echo "Horee...";
}
