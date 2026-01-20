<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>::Studi::</title>
</head>

<body>
    <form action="proses_radiobutton.php" method="post">
        <div>
            Nama : <input type="text" name="nama" id="" required>
        </div>
        <div>
            Pendidikan Saat Ini :<br>
            <input type="radio" name="pendidikan" value="SD"> SD <br>
            <input type="radio" name="pendidikan" value="SMP"> SMP <br>
            <input type="radio" name="pendidikan" value="SMA"> SMA <br>
            <input type="radio" name="pendidikan" value="D3"> D3 <br>
            <input type="radio" name="pendidikan" value="S1"> S1 <br>
            <input type="radio" name="pendidikan" value="S2"> S2 <br>
            <input type="radio" name="pendidikan" value="S3"> S3 <br>
        </div>
        <div>
            Lokasi Pendidikan : <input type="text" name="lokasi" id="">
        </div>
        <div>
            <input type="submit" value="Kirim">
        </div>
    </form>
</body>

</html>