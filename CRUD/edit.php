<html>

<head>
    <title>Edit Data</title>
</head>

<body>

    <?php
    include 'konek.php';

    $action = isset($_POST['action']) ? $_POST['action'] : "";

    if ($action == "update") {
        $id     = $mysqli->real_escape_string($_POST['id']);
        $nama   = $mysqli->real_escape_string($_POST['nama']);
        $alamat = $mysqli->real_escape_string($_POST['alamat']);
        $hobi   = $mysqli->real_escape_string($_POST['hobi']);

        $query = "UPDATE biodata SET 
                nama   = '$nama', 
                alamat = '$alamat', 
                hobi   = '$hobi' 
              WHERE id = '$id'";

        // Eksekusi variabel query
        if ($mysqli->query($query)) {
            header("Location: index.php");
        } else {
            echo "Data gagal diubah: " . $mysqli->error;
        }
    }

    $id    = $mysqli->real_escape_string($_GET['id']);
    $query = "SELECT id, nama, alamat, hobi 
          FROM biodata 
          WHERE id = '$id' 
          LIMIT 0,1";

    $result = $mysqli->query($query);
    $row    = $result->fetch_assoc();

    $id     = $row['id'];
    $nama   = $row['nama'];
    $alamat = $row['alamat'];
    $hobi   = $row['hobi'];
    ?>

    <form action='edit.php?id=<?php echo $id; ?>' method='post' border='0'>
        <table>
            <tr>
                <td>Nama</td>
                <td><input type='text' name='nama' value='<?php echo $nama; ?>' required /></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type='text' name='alamat' value='<?php echo $alamat; ?>' required /></td>
            </tr>
            <tr>
                <td>Hobi</td>
                <td><input type='text' name='hobi' value='<?php echo $hobi; ?>' required /></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type='hidden' name='id' value='<?php echo $id ?>' />

                    <input type='hidden' name='action' value='update' />
                    <input type='submit' value='Edit' />

                    <br><br>
                    <a href='index.php'>Kembali ke Halaman Utama</a>
                </td>
            </tr>
        </table>
    </form>

</body>

</html>