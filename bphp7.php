<?php

function Present()
{
    echo "Assalamulaikum,<br>";
    echo "Perkenalkan, nama saya Fikri Ufayrah<br>";
    echo "Senang berkenalan dengan anda<br>";
};

Present();

echo "<hr>";

function umur($thn_lhr, $thn_skr)
{
    $umur = $thn_skr - $thn_lhr;
    return $umur;
}

echo "Umur saya adalah " . umur(2006, 2025) . " tahun";
