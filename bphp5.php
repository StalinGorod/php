<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Array</title>
</head>

<body>
    <center>
        <h3>Ini Adalah Contoh Array</h3>
    </center>
    <?php

    $barang = ['Buku Tulis', 'Pena', 'Penghapus', 'Pensil', 'Spidol'];

    // echo $barang[0] . "<br>" . $barang[1] . "<br>" . $barang[2];

    // for ($i = 0; $i < count($barang); $i++) {
    //     echo $barang[$i] . "<br>";
    // }

    # Menambah Isi Array
    $barang[5] = "Tas";
    $barang[] = "Piring";

    # Menghapus Array
    unset($barang[2]);

    foreach ($barang as $b) {
        echo $b . "<br>";
    }

    echo "<hr>";

    echo "<pre>";
    print_r($barang);
    echo "</pre>";
    ?>
</body>

</html>