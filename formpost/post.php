<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php

    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $pesan = $_POST['pesan'];

        echo 'Halo Selamat Datang ' . $nama . "<br>";
        echo 'Pesan Anda Adalah <i>' . $pesan . "</i><br>";
    }

    ?>

    <a href="bphp9.php">Back</a>
</body>

</html>