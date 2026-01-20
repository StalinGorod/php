<?php

$nama = $_POST['nama'];
$program = $_POST['program'];

echo "Halooo..." . $nama . "<br>";
echo "Program Yang Anda Kuasai adalah : <br>";
foreach ($program as $p) {
    echo "- $p <br>";
}
