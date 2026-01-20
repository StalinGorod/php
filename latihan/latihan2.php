<?php
$a = 31;
$b = 7;

echo "nilai a = " . $a . "<br>";
echo "nilai b = " . $b . "<br><hr>";

if ($a > $b) {
    echo "a lebih besar daripada b";
} elseif ($a < $b) {
    echo "a lebih kecil daripada b";
} elseif ($a == $b) {
    echo "a sama dengan b";
} else {
    echo "data tidak valid";
}
