<?php

class mobil
{
    public $warna;
    public $merk;

    public function gas()
    {
        echo "Mobil Maju<br>";
    }
    public function rem()
    {
        echo "Mobil Berhenti";
    }
}

$mobil = new mobil();
$mobil->warna = "Putih";
$mobil->merk = "GTR R-35";
echo "Mobil Saya Warna $mobil->warna<br>";
echo "Mobil Saya Merk $mobil->merk<br><br>";

$mobil->gas();
$mobil->rem();
