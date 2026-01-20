<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>::Pemilihan Bahasa Pemrograman::</title>
</head>

<body>
    <form action="hasil.php" method="post">
        <div>
            <td>Nama</td>
            <td>: <input type="text" name="nama" id="" required></td>
        </div>
        <div>
            <td>Bahasa Pemrograman Yang Anda Kuasai :</td><br>
            <input type="checkbox" name="program[]" value="ASP.Net"> ASP.Net <br>
            <input type="checkbox" name="program[]" value="Assembly"> Assembly <br>
            <input type="checkbox" name="program[]" value="C"> Bahasa C <br>
            <input type="checkbox" name="program[]" value="Java"> Java <br>
            <input type="checkbox" name="program[]" value="PHP"> PHP <br>
            <input type="checkbox" name="program[]" value="Perl"> Perl <br>
        </div>
        <div>
            <input type="submit" value="Kirim">
        </div>
    </form>
</body>

</html>