<?php
if (isset($_GET['id'])) {
    include 'konek.php';

    $id = $mysqli->real_escape_string($_GET['id']);
    $query = "DELETE FROM biodata WHERE id = $id";

    if ($mysqli->query($query)) {
        echo "Data berhasil dihapus";
    } else {
        echo "Gagal menghapus data: " . $mysqli->error;
    }

    $mysqli->close();
    header("Location: index.php");
} else {
    echo "ID tidak ditemukan";
}
