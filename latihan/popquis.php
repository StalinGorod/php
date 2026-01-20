<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <h3>Kategori Tinggi dan Berat Badan</h3>
        <div>Masukkan Nama : <input type="text" name="user" id="" required></div><br>
        <div>Pilih Kategori Berat Badan :
            <select name="bb" id="">
                <option value="++" selected>..::Silakan Pilih::..</option>
                <option value="ringan">Ringan < 50kg</option>
                <option value="normal">Normal 50kg - 70kg</option>
                <option value="berat">Berat > 70kg</option>
            </select>
        </div><br>
        <div>Pilih Kategori Tinggi Badan :
            <select name="tb" id="">
                <option value="--" selected>..::Silakan Pilih::..</option>
                <option value="pendek">Pendek < 150cm</option>
                <option value="sedang">Sedang 150cm - 170cm</option>
                <option value="tinggi">Tinggi > 170cm</option>
            </select>
        </div><br>
        <div><input type="submit" name="simpan" value="Kirim Jawaban"></div>
    </form>
</body>

</html>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['user'];
    $bb = $_POST['bb'];
    $tb = $_POST['tb'];

    if ($bb == '++' && $tb == '--') {
        echo "Hasil Tidak dianalisis";
    } elseif ($bb == 'normal' && $tb == 'sedang') {
        $ket = "Normal";
    } elseif ($bb == 'ringan' && $tb == 'pendek') {
        $ket = "Kurus";
    } elseif ($bb == 'berat' && $tb == 'tinggi') {
        $ket = "Gemuk";
    }

    if (isset($ket)) {
        echo "<br>Nama : " . $nama . "<br>";
        echo "Hasil Analisis = " . $tb . " - " . $bb . "<br>";
        echo "<b>$ket</b>";
    }
}
?>