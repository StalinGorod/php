<?php

# Array Asosiatif
$artikel = [
    "Judul" => "Belajar Pemrograman PHP",
    "Penulis" => "Fikri Ufayrah",
    "View" => 450,
];

echo "<h3>" . $artikel["Judul"] . "</h3>";
echo "<p>oleh: " . $artikel["Penulis"] . "</p>";
echo "<p>View: " . $artikel["View"] . "</p>";
echo "<hr>";

# Array Multidimensi
$mobil = array(
    array("Volvo", 22, 18),
    array("BMW", 34, 25),
    array("Lexus", 70, 45),
    array("Hyundai", 66, 7),
);

echo $mobil[0][0] . " Tersedia: " . $mobil[0][1] . " Unit, Terjual: " . $mobil[0][2] . "<br>";
echo $mobil[1][0] . " Tersedia: " . $mobil[1][1] . " Unit, Terjual: " . $mobil[1][2] . "<br>";
echo $mobil[2][0] . " Tersedia: " . $mobil[2][1] . " Unit, Terjual: " . $mobil[2][2] . "<br>";
echo $mobil[3][0] . " Tersedia: " . $mobil[3][1] . " Unit, Terjual: " . $mobil[3][2] . "<br>";
