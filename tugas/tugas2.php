<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kalkulator Dengan Combobox</title>
</head>

<body>
    <form action="" method="post">
        <h3>Perhitungan Aritmatika</h3>
        <table border="1">
            <div>Nilai A : <input type="text" name="a" id=""></div>
            <div>Nilai B : <input type="text" name="b" id=""></div>
            <div>Perhitungan :
                <select name="perhitungan" id="">
                    <option value="++" selected>..::Silakan Pilih::..</option>
                    <option value="tambah">Penjumlahan [a+b]</option>
                    <option value="kurang">Pengurangan [a-b]</option>
                    <option value="kali">Perkalian [a*b]</option>
                    <option value="bagi">Pembagian [a/b]</option>
                </select>
            </div>
            <div><input type="submit" value="Hitung" name="hitung"></div>
        </table>
    </form>
</body>

</html>

<?php

if (isset($_POST['hitung'])) {
    $hitung = $_POST['perhitungan'];
    $a = $_POST['a'];
    $b = $_POST['b'];

    if ($hitung == '++') {
        echo "Anda Belum Memilih Perhitungan";
    } elseif ($hitung == 'tambah') {
        $hasil = $a + $b;
        $ket = "penjumlahan";
    } elseif ($hitung == 'kurang') {
        $hasil = $a - $b;
        $ket = "pengurangan";
    } elseif ($hitung == 'kali') {
        $hasil = $a * $b;
        $ket = "perkalian";
    } elseif ($hitung == 'bagi') {
        $hasil = $a / $b;
        $ket = "pembagian";
    }

    if (isset($ket) && isset($hasil)) {
        echo "Nilai A = " . $a . "<br>";
        echo "Nilai B = " . $b . "<br>";
        echo "Hasil $ket kedua bilangan tersebut adalah " . $hasil;
    }
}
?>