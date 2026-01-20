<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>::Menggunakan Textarea::</title>
</head>

<body>
    <form action="" method="post">
        <div>
            Nama : <input type="text" name="nama" id="" required><br>
        </div>
        <div>
            Pesan : <br><textarea name="pesan" id="" cols="30" rows="5" required></textarea><br>
        </div>
        <div>
            <input type="submit" name="submit" value="Submit">
        </div>
    </form>
</body>

</html>

<?php

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $pesan = $_POST['pesan'];

    echo $nama . " Menulis Pesan : <br>" . $pesan;
}
