<!DOCTYPE html>
<html>

<head>
    <title>:: Data Biodata ::</title>
    <script type="text/javascript">
        function delete_data(id) {
            if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                window.location.href = 'delete.php?id=' + id;
            }
        }
    </script>
</head>

<body>

    <?php
    include 'konek.php';

    $query = "SELECT * FROM biodata";

    $result = $mysqli->query($query);

    $num_results = $result->num_rows;

    echo "<div><a href='tambah.php'>Tambah Data Baru</a></div>";

    if ($num_results > 0) {
        echo "<table border='1'>";

        echo "<tr>";
        echo "<th>Nama</th>";
        echo "<th>Alamat</th>";
        echo "<th>Hobi</th>";
        echo "<th>Aksi</th>";
        echo "</tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['nama']}</td>";
            echo "<td>{$row['alamat']}</td>";
            echo "<td>{$row['hobi']}</td>";
            echo "<td>";
            echo "<a href='edit.php?id={$row['id']}'>Edit</a>";
            echo " / ";
            echo "<a href='#' onclick='delete_data({$row['id']});'>Hapus</a>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Data tidak ditemukan";
    }

    $result->free();
    $mysqli->close();
    ?>

</body>

</html>