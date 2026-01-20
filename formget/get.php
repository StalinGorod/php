<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php

    if (isset($_GET['submit'])) {
        $nama = $_GET['nama'];
        $pesan = $_GET['pesan'];

        echo 'Halo Selamat Datang ' . $nama . "<br>";
        echo 'Pesan Anda Adalah <i>' . $pesan . "</i><br>";
    }

    ?>

    <a href="bphp8.php">Back</a>
</body>

</html>