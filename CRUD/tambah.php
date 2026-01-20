<!DOCTYPE html>
<html>

<head>
    <title>Menambahkan Data</title>
</head>

<body>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include 'konek.php';

        $nama   = $mysqli->real_escape_string($_POST['nama']);
        $alamat = $mysqli->real_escape_string($_POST['alamat']);
        $hobi   = $mysqli->real_escape_string($_POST['hobi']);

        $query = "INSERT INTO biodata (nama, alamat, hobi) VALUES ('$nama', '$alamat', '$hobi')";

        if ($mysqli->query($query)) {
            header("Location: index.php");
            exit;
        } else {
            echo "<p><b>Gagal menambahkan data:</b> " . $mysqli->error . "</p>";
        }

        $mysqli->close();
    }
    ?>

    <form action="" method="POST">
        <table>
            <tr>
                <td>Nama</td>
                <td>: <input type="text" name="nama" required /></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: <input type="text" name="alamat" required /></td>
            </tr>
            <tr>
                <td>Hobi</td>
                <td>: <input type="text" name="hobi" required /></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <br>
                    <button type="submit">Simpan Data</button>
                    <a href="index.php"><button type="button">Kembali ke Halaman Utama</button></a>
                </td>
            </tr>
        </table>
    </form>

</body>

</html>